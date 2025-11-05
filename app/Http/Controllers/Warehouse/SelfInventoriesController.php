<?php

namespace App\Http\Controllers\Warehouse;

use App\Helpers\CmcS3Helper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use App\Employee;
use App\ExcelExports\PositionInventoryReportList;
use App\ExcelExports\SelfInventoryRequestReport;
use App\Helpers\NotificationHelper;
use App\Http\Traits\ResponseTrait;
use App\Model\Warehouse\SelfInventory as ThisModel;
use App\Model\Warehouse\SelfInventoryProductPositionDetail;
use App\Model\Warehouse\Warehouse;

use Validator;
use DB;
use \stdClass;
use Response;
use \Carbon\Carbon;
use App\Model\Common\ReportTemplate;
use App\Model\Common\Notification;
use App\Model\Product\Unit;
use App\Model\Warehouse\Inventory\SelfInventoryRequest;
use App\Model\Warehouse\Inventory\SelfInventoryRequestAll;
use App\Model\Warehouse\Position;
use App\Model\Warehouse\SelfInventory;
use App\Model\Warehouse\SelfInventoryHasWarehouse;
use App\Model\Warehouse\SelfInventoryProductPositionDetailResult;
use App\Model\Warehouse\WarehouseImportLot;
use App\Product;

;
use Illuminate\Support\Facades\Redis;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;

class SelfInventoriesController extends Controller
{
    use ResponseTrait;
    protected $view = 'warehouse.self_inventories';
    public function create(Request $request) {
        return view($this->view.'.create', compact([]));
    }

    public function index(Request $request) {
        $type = $request->type ?? 'index';
        return view($this->view.'.index', compact(['type']));
    }

    public function all() {
        return view($this->view.'.all');
    }

    // Hàm phân trang, search cho datatable
	public function searchData(Request $request)
	{
		$objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<a href="'.route('self_inventory.show', $object->id).'">'.$object->code.'</a>';
            })
            ->addColumn('warehouse', function ($object) {
                return $object->warehouse_names;
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('approve_time', function ($object) {
                return $object->approve_time ? Carbon::parse($object->approve_time)->format("d/m/Y") :'';
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('approver', function ($object) {
                return $object->approver_id ? $object->approver->fullname : '';
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, ThisModel::STATUSES);
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->canEdit()) {
                    $result = $result.' <a href="'.route('self_inventory.edit', $object->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa</a>';
                    $result = $result.' <a href="'.route('self_inventory.delete', $object->id).'" class="dropdown-item delete" title="Xóa"><i class="fa fa-angle-right"></i> Xóa</a>';
                }
                if ($object->canUpdateResult()) {
                    $result = $result.' <a href="'.route('self_inventory.show', $object->id).'" class="dropdown-item" title="Cập nhật kết quả"><i class="fa fa-angle-right"></i> Cập nhật kết quả</a>';
                }
                if ($object->canApprove()) {
                    $result = $result.' <a href="'.route('self_inventory.show', $object->id).'" class="dropdown-item" title="Duyệt"><i class="fa fa-angle-right"></i> Duyệt</a>';
                }
                if ($object->canHandle()) {
                    $result = $result.' <a href="'.route('self_inventory.show', $object->id).'" class="dropdown-item" title="Xử lý"><i class="fa fa-angle-right"></i> Xử lý</a>';
                }
                $result = $result.'<a href="'.route('self_inventory.print', $object->id).'" title="In" class="dropdown-item show-barcode" target="_blank"><i class="fa fa-angle-right"></i>In</a>';
                $result = $result.'<a href="'.route('self_inventory.export', $object->id).'" title="Xuất excel" class="dropdown-item show-barcode" target="_blank"><i class="fa fa-angle-right"></i>Xuất excel</a>';
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'action', 'status'])
            ->addIndexColumn()
            ->make(true);
    }

    public function print(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $template = ReportTemplate::where('id', ReportTemplate::PHIEU_KIEM_KE_THEO_MAT_HANG)->firstOrFail();
        $template = fillReport($template->template, $object->print_data);
        $template = clearNull($template);
        return view('print_landscape', compact('template'));
    }

    public function printList(Request $request) {
        $data = ThisModel::searchByFilter($request)->get();
        $result['CHI_TIET'] = ThisModel::printListData($data);
        $result['NGAY'] = Carbon::now()->format('d');
        $result['THANG'] = Carbon::now()->format('m');
        $result['NAM'] = Carbon::now()->format('Y');
        $template = ReportTemplate::where('id', ReportTemplate::DANH_SACH_PHIEU_KIEM_KE_THEO_HANG_HOA)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function exportList(Request $request) {
        $data = ThisModel::searchByFilter($request)->get();
        $result['CHI_TIET'] = ThisModel::printListData($data);
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Danh sách phiếu kiểm kê theo hàng hóa';

        return (new PositionInventoryReportList())
            ->forData($result)
            ->download('danh_sach_phieu_kiem_ke_theo_hang_hoa.xlsx');
    }

    public function export(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        $result = $object->print_data;

        return (new SelfInventoryRequestReport())
            ->forData($result)
            ->download('phieu_kiem_ke_theo_mat_hang_'.$object->code.'.xlsx');
    }

    public function show(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $data = ThisModel::getDataForShow($id);

        return view($this->view.'.show', compact(['data', 'object']));
    }

    public function edit(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');
        $data = ThisModel::getDataForEdit($id);

        return view($this->view.'.edit', compact(['data', 'object']));
    }


    public function store(Request $request) {
        $rule = [
            'warehouses' => 'required|array|min:1',
            'warehouses.*' => 'required|exists:warehouses,id',
            'company_rentals' => 'required|array',
            'company_rentals.*' => 'required|exists:companies,id',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id|distinct',
            'products.*.qty' => 'required|numeric',
            'products.*.positions' => 'required|array|min:1',
            'products.*.positions.*.position_id' => 'required|exists:positions,id',
            'products.*.positions.*.details' => 'required|array|min:1',
            'products.*.positions.*.details.*.import_lot_id' => 'required|exists:warehouse_import_lots,id',
            'products.*.positions.*.details.*.qty' => 'required|numeric|min:0|not_in:0|max:999999999',
            'status' => 'required|in:1,3',
            'members' => 'required|array',
            'members.*.employee_id' => 'required',
            'products.*.positions.*.details.*.results' => 'required|array',
            'products.*.positions.*.details.*.results.*.unit_id' => 'required',
            'products.*.positions.*.details.*.results.*.qty' => 'required|numeric'
        ];

        $validate = Validator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Tạo thất bại!', $validate->errors());
        }

        list ($status, $message) = ThisModel::checkPending($request->products, $request->warehouses);
        if ($request->status == ThisModel::DANG_KIEM && $status) {
            return $this->responseErrors($message);
        }


        DB::beginTransaction();
        try {
            $object = new ThisModel();
            $object->note = $request->note;
            $object->status = $request->status;
            $object->inventory_date = Carbon::now();
            $object->self_inventory_request_id = $request->self_inventory_request_id;
            $object->self_inventory_request_all_id = $request->self_inventory_request_all_id;
            $object->save();

            if ($object->self_inventory_request_all_id) {
                list($status, $message, $valid_products) = $object->validateProducts($request->products);
                if (!$status) {
                    return $this->responseErrors($message, $valid_products);
                }
            }


            $object->generateCode();
            $object->warehouses()->sync($request->warehouses);
            $object->company_rentals()->sync($request->company_rentals);
            $object->syncProducts($request->products);
            $object->syncMembers($request->members);

            $self_inventory_request = $object->self_inventory_request;
            if ($self_inventory_request) {
                $self_inventory_request->status = SelfInventoryRequest::DA_LAP_KIEM_KE;
                $self_inventory_request->save();
            }

            DB::commit();
            return $this->responseSuccess('Tạo thành công');
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function update(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) {
            return $this->responseErrors('Bạn không có quyền sửa phiếu này');
        };
        $rule = [
            'warehouses' => 'required|array|min:1',
            'warehouses.*' => 'required|exists:warehouses,id',
            'company_rentals' => 'required|array',
            'company_rentals.*' => 'required|exists:companies,id',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id|distinct',
            'products.*.positions' => 'required|array|min:1',
            'products.*.positions.*.position_id' => 'required|exists:positions,id',
            'products.*.positions.*.details' => 'required|array|min:1',
            'products.*.positions.*.details.*.import_lot_id' => 'required|exists:warehouse_import_lots,id',
            'products.*.positions.*.details.*.qty' => 'required|numeric|min:0|not_in:0|max:999999999',
            'status' => 'required|in:1,3',
        ];

        $validate = Validator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Sửa thất bại!', $validate->errors());
        }

        list ($status, $message) = ThisModel::checkPending($request->products, $request->warehouses);
        if ($request->status == ThisModel::DANG_KIEM && $status) {
            return $this->responseErrors($message);
        }

        DB::beginTransaction();
        try {
            /** @var SelfInventory $object */
            $object->note = $request->note;
            $object->status = $request->status;
            $object->inventory_date = Carbon::now();
            $object->self_inventory_request_id = $request->self_inventory_request_id;
            $object->self_inventory_request_all_id = $request->self_inventory_request_all_id;
            $object->save();

            if ($object->self_inventory_request_all_id) {
                list($status, $message, $valid_products) = $object->validateProducts($request->products);
                if (!$status) {
                    return $this->responseErrors($message, $valid_products);
                }
            }

            $object->warehouses()->sync($request->warehouses);
            $object->company_rentals()->sync($request->company_rentals);
            $object->syncProducts($request->products);
            $object->syncMembers($request->members);

            DB::commit();
            return $this->responseSuccess('Sửa thành công');
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function storeResult(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canUpdateResult()) {
            return $this->responseErrors('Bạn không có quyền cập nhật phiếu này');
        };
        $rule = [
            'other_products' => 'nullable|array',
            'other_products.*.product_name' => 'required',
            'other_products.*.unit_id' => 'required',
            'other_products.*.positions' => 'nullable|array',
            'other_products.*.positions.*.real_qty' => 'required|numeric',
            'other_products.*.positions.*.position_id' => 'required',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id|distinct',
            'products.*.positions' => 'required|array|min:1',
            'products.*.positions.*.position_id' => 'required|exists:positions,id',
            'products.*.positions.*.details' => 'required|array|min:1',
            'products.*.positions.*.details.*.import_lot_id' => 'required|exists:warehouse_import_lots,id',
            'products.*.positions.*.details.*.qty' => 'required|numeric|min:0|not_in:0|max:999999999',
            'products.*.positions.*.details.*.results' => 'required|array',
            'products.*.positions.*.details.*.results.*.real_qty' => 'required|numeric',
            'products.*.positions.*.details.*.results.*.diff_qty' => 'required|numeric',
            'attachments.*' => 'required|file|mimes:pdf,png,jpg,jpeg',
        ];

        if (!$object->result_attachments) {
            $rule = array_merge($rule, [
                'attachments' => 'required|array|min:1',
            ]);
        }
        $request_all = $request->all();
        $request_all['products'] = json_decode($request->products, true);
        $request_all['other_products'] = json_decode($request->other_products, true);
        $validate = Validator::make(
            $request_all,
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Thao tác thất bại!', $validate->errors());
        }

        DB::beginTransaction();
        try {
            $data_update = [];
            foreach($request_all['products'] as $p) {
                foreach($p['positions'] as $po) {
                    foreach($po['details'] as $d) {
                        foreach($d['results'] as $res) {
                            $data_update[] = [
                                'id' => $res['id'],
                                'real_qty' => $res['real_qty'] ?? 0,
                                'note' => $res['note'],
                                'diff_qty' => $res['diff_qty'] ?? 0
                            ];

                        }
                    }
                }
            }
            $real_qty = [];
            $params_real_qty = [];
            $note = [];
            $params_note = [];
            $diff_qty = [];
            $params_diff_qty = [];
            $ids = [];
            foreach ($data_update as  $item) {
                $id = (int) $item['id'];
                $real_qty[] = "WHEN {$id} then ?";
                $params_real_qty[] = $item['real_qty'];
                $note[] = "WHEN {$id} then ?";
                $params_note[] = $item['note'];
                $diff_qty[] = "WHEN {$id} then ?";
                $params_diff_qty[] = $item['diff_qty'];
                $ids[] = $id;
            }
            $ids = implode(',', $ids);
            $real_qty = implode(' ', $real_qty);
            $note = implode(' ', $note);
            $diff_qty = implode(' ', $diff_qty);

            DB::statement("UPDATE `self_inventory_product_position_detail_results` SET
            `real_qty` = CASE `id` {$real_qty} END,
            `note` = CASE `id` {$note} END,
            `diff_qty` = CASE `id` {$diff_qty} END
            WHERE `id` in ({$ids})", array_merge($params_real_qty, $params_note, $params_diff_qty));

            $object->syncOtherProducts($request_all['other_products']);

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'self_inventories');
                $results[] = $object->result_attachments;
                $object->result_attachments = join(', ', $results);
            }

            $object->is_update_result = 1;
            $object->status = ThisModel::CHO_KT_DUYET;
            $object->save();

            // gửi thông báo
            if ($object->status == ThisModel::CHO_KT_DUYET) {
                $url = route('self_inventory.show', $object->id, false);
                NotificationHelper::sendNotifyWithPermission('Kế toán kho', $url, 'Bạn có 1 phiếu kiểm kê hàng hóa cần duyệt');
            }
            DB::commit();
            return $this->responseSuccess('Thao tác thành công');
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function delete($id) {
        $object = ThisModel::findOrFail($id);
        if(!$object->canEdit()) {
            $message = array(
                "message" => "Không thể xóa!",
                "alert-type" => "warning"
            );
            return redirect()->back()->with($message);
        }

        DB::beginTransaction();
        try {
            $object->removeFromDB();

            $message = array(
                "message" => "Xóa thành công!",
                "alert-type" => "success"
            );

            DB::commit();
            return redirect()->back()->with($message);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }


    public function approve(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canApprove()) {
            return $this->responseErrors('Bạn không có quyền duyệt phiếu này');
        };

        $rule = [
            'comment' => 'nullable',
            'attachments' => 'nullable|array|min:0',
            'attachments.*' => 'file|mimes:pdf,png,jpg,jpeg',
        ];

        $validate = Validator::make(
            $request->all(),
            $rule
        );


        if ($validate->fails()) {
            return $this->responseErrors('Thao tác thất bại!', $validate->errors());
        }

        DB::beginTransaction();
        try {

            // if ($request->attachments) {
            //     $s3Client = new CmcS3Helper();
            //     $results = $s3Client->putFiles($request->attachments, 'self_inventories');
            //     $results[] = $object->attachments;
            //     $object->attachments = join(', ', $results);
            // }

            // $object->approver_comment = $request->approver_comment;
            $object->approver_id = auth()->user()->id;
            $object->comment = $request->comment;
            $object->save();

            $results = SelfInventoryProductPositionDetailResult::query()->where('self_inventory_id', $id)->get();
            $status = false;
            foreach ($results as $item) {
                if ($item->diff_qty != 0) {
                    $status = true;
                }
            }
            if ($status) {
                $object->status = ThisModel::CHO_XU_LY;
                $object->save();

                // thông báo cho người xử lý
                $url = route('self_inventory.show', $object->id, false);
                NotificationHelper::sendNotifyWithPermission('Xử lý phiếu kiểm kê hàng hóa', $url, 'Bạn có 1 phiếu kiểm kê hàng hóa cần xử lý');
            } else {
                $object->status = ThisModel::HOAN_THANH;
                $object->save();
            }
            DB::commit();
            return $this->responseSuccess('Thao tác thành công');
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function unApprove(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canApprove()) {
            return $this->responseErrors('Bạn không có quyền duyệt phiếu này');
        };

        $rule = [
            'comment' => 'required',
        ];

        $validate = Validator::make(
            $request->all(),
            $rule
        );


        if ($validate->fails()) {
            return $this->responseErrors('Thao tác thất bại!', $validate->errors());
        }

        DB::beginTransaction();
        try {
            $object->approver_id = auth()->user()->id;
            $object->status = ThisModel::KHONG_DUYET;
            $object->comment = $request->comment;
            $object->save();

            // thông báo cho người xử lý
            $url = route('self_inventory.show', $object->id, false);
            NotificationHelper::sendNotify($object->created_by, $url, auth()->user()->fullname. ' đã từ chối duyệt phiếu kiểm kê hàng hóa của bạn');

            DB::commit();
            return $this->responseSuccess('Thao tác thành công');
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    /**
     * @param Request $request
     * @return RedirectResponse
     */
    public function mark(Request $request)
    {
        $position_detail = SelfInventoryProductPositionDetail::query()->where('id', $request->inventory_position_detail_id)->firstOrFail();
        $position_detail->type_mark = $request->type;
        $position_detail->save();
        return redirect()->back();
    }

    public function getDataForPositionTransfer ($id) {
        $object = SelfInventory::find($id);
        if (!$object->canPositionTransfer()) {
            return $this->responseErrors('Không có quyền');
        }
        $warehouse_id = SelfInventoryHasWarehouse::query()->where('self_inventory_id', $id)->value('warehouse_id');
        $data = SelfInventory::getDataForTransfer($id,  $warehouse_id);
        foreach ($data as $item) {
            $product = Product::query()->find($item->product_id);
            $item->units = $product->units_info;
            $item->qty = abs($item->diff_qty) - $item->handled_qty;
            $item->import_lot = WarehouseImportLot::query()->find($item->import_lot_id);
            $item->model = $product->model;
            $position = Position::query()->find($item->position_id);
            $item->from_position = $position;
        }
        $result = [
            'data' => $data,
            'warehouse_id' => $warehouse_id
        ];
        return $this->responseSuccess($result);
    }

    public function getWarehouseIdsInventory ($id) {
        $warehouse_ids = SelfInventoryHasWarehouse::query()->where('self_inventory_id', $id)->pluck('warehouse_id');
        return $this->responseSuccess($warehouse_ids);
    }

    public function getForWarehouseInventoryImport (Request $request, $id) {
        $warehouse_id = $request->warehouse_id;
        if (!$warehouse_id) return $this->responseErrors('Không đủ dữ liệu');
        /** @var SelfInventory $object */
        $object = SelfInventory::query()->find($id);
        if (!$object->canInventoryImport()) {
            return $this->responseErrors('Không có quyền');
        }
        $data = $object->getForWarehouseInventoryImport($warehouse_id);
        $result = [
            'data' => $data,
            'self_inventory_code' => $object->code,
        ];
        return $this->responseSuccess($result);

    }

    public function getForWarehouseInventoryExport (Request $request, $id) {
        $warehouse_id = $request->warehouse_id;
        if (!$warehouse_id) return $this->responseErrors('Không đủ dữ liệu');
        /** @var SelfInventory $object */
        $object = SelfInventory::query()->find($id);
        if (!$object->canInventoryExport()) {
            return $this->responseErrors('Không có quyền');
        }
        $data = $object->getForWarehouseInventoryExport($warehouse_id)->toArray();
        foreach ($data as $key => $d) {
            $product = Product::findOrFail($d['product_id']);
            $d['price'] = $product->base_price;
            $data[$key] = $d;
        }

        $result = [
            'data' => $data,
            'self_inventory_code' => $object->code,
        ];
        return $this->responseSuccess($result);

    }

    public function getDataForSelfInventory($id) {
        $object = ThisModel::getDataForShow($id);

        return $this->responseSuccess($object);
    }

    public function getDataForSelfInventoryRequest(Request $request)
    {
        $self_inventory_requests = SelfInventoryRequest::select([
            'id', 'code', 'created_by', 'created_at',
            \DB::raw("'self_inventory_request' as type")
        ])->where('status', SelfInventoryRequest::DANG_KIEM);

        $now = Carbon::now()->format('Y-m-d');
        $self_inventory_request_alls = SelfInventoryRequestAll::select([
            'id', 'code', 'created_by', 'created_at',
            \DB::raw("'self_inventory_request_all' as type")
        ])
        ->whereDate('inventory_date_from', '>=', $now)
        ->whereDate('inventory_date_to', '<=', $now)
        ->where('status', SelfInventoryRequestAll::DA_DUYET);

        if (!empty($request->code)) {
            $self_inventory_requests->where('code', 'like', '%'.$request->code.'%');
            $self_inventory_request_alls->where('code', 'like', '%'.$request->code.'%');
        }

        if (!empty($request->created_by)) {
            $self_inventory_requests->where('created_by', $request->created_by);
            $self_inventory_request_alls->where('created_by', $request->created_by);
        }
        $objects = $self_inventory_requests->union($self_inventory_request_alls);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                if ($object->type == 'self_inventory_request') {
                    return '<a target="_blank" href="'.route('selfInventoryRequest.show', $object->id).'">'.$object->code.'</a>';
                }
                return '<a target="_blank" href="'.route('selfInventoryRequestAll.show', $object->id).'">'.$object->code.'</a>';
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->rawColumns(['code'])
            ->addIndexColumn()
            ->make(true);
    }

}
