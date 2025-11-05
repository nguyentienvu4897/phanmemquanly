<?php

namespace App\Http\Controllers\Warehouse;

use App\ExcelExports\PositionInventToryReport;
use App\ExcelImports\PositionInvetoryImport;
use App\Helpers\CmcS3Helper;
use App\Services\PositionInventory\PositionInventoryService;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use App\Employee;
use App\Model\Warehouse\PositionInventory as ThisModel;
use App\Model\Warehouse\PositionInventoryItemProductDetail;
use App\Model\Warehouse\Warehouse;
use App\Model\Warehouse\House;
use App\Model\Warehouse\Row;
use App\Model\Warehouse\Space;
use App\Model\Warehouse\Position;
use App\Model\Warehouse\Stock;
use App\Model\Warehouse\AccountingStockLog;
use App\Model\Warehouse\StockPositionLog;
use App\Model\Warehouse\StockPosition;
use App\Model\Product\ProductUnit;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\HeadingRowImport;
use Maatwebsite\Excel\Imports\HeadingRowFormatter;
use Validator;
use DB;
use \stdClass;
use Response;
use \Carbon\Carbon;
use App\Model\Common\ReportTemplate;
use App\CustomClasses\Report;
use App\ExcelExports\PositionInventoryReportList;
use App\Helpers\NotificationHelper;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\Notification;
use App\Model\Warehouse\PositionInventory;
use App\Model\Warehouse\PositionInventoryHasHouse;
use App\Model\Warehouse\PositionInventoryHasPosition;
use App\Model\Warehouse\PositionInventoryHasRow;
use App\Model\Warehouse\PositionInventoryHasSpace;
use App\Model\Warehouse\PositionInventoryHasWarehouse;
use App\Model\Warehouse\PositionInventoryItem;
use App\Model\Warehouse\PositionInventoryItemProduct;
use App\Model\Warehouse\PositionInventoryItemProductCompany;
use App\Model\Warehouse\PositionInventoryItemProductDetailResult;
use App\Model\Warehouse\PositionInventoryMember;
use App\Model\Warehouse\WarehouseImportLot;
use App\Product;
use Exception;

;
use Illuminate\Support\Facades\Redis;
use phpDocumentor\Reflection\Types\This;
use Yajra\DataTables\DataTables;

class PositionInventoryResultsController extends Controller
{
    use ResponseTrait;
    protected $view = 'warehouse.position_inventory_results';

    public function create(Request $request) {
        if (!auth()->user()->can('Lập phiếu kiểm kê kho theo vị trí')) {
            return view('not_found');
        }

        $position_inventory_id = $request->position_inventory_id ?? null;
        $data = null;
        if ($position_inventory_id) {
            $data = PositionInventory::getDataForShow($position_inventory_id);
            if (!$data->canApprove()) {
                return view('not_found');
            }
            $data->parent_code = $data->code;
            $data->parent_id = $data->id;
        }
        return view($this->view.'.create', compact(['data', 'position_inventory_id']));
    }

    public function index(Request $request) {
        $type = $request->type ?? 'index';
        return view($this->view.'.index', compact(['type']));
    }


    // Hàm phân trang, search cho datatable
	public function searchData(Request $request)
	{
		$objects = ThisModel::searchByFilter($request, 'result');

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<a href="'.route('positionInventoryResult.show', $object->id).'">'.$object->code.'</a>';
            })
            ->addColumn('warehouse', function ($object) {
                return $object->warehouse_names;
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('approve_time', function ($object) {
                return $object->approve_time ? Carbon::parse($object->approve_time)->format("d/m/Y") : '';
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('approver', function ($object) {
                return $object->approver_id ? $object->approver->fullname : '';
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, ThisModel::KK_STATUSES);
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';

                if ($object->canUpdateResult()) {
                    $result = $result.' <a href="'.route('positionInventoryResult.show',  $object->id).'" class="dropdown-item" title="Nhập kết quả"><i class="fa fa-angle-right"></i> Nhập kết quả</a>';
                }

                if ($object->canApprove()) {
                    $result = $result.' <a href="'.route('positionInventoryResult.show',  $object->id).'" class="dropdown-item" title="Duyệt"><i class="fa fa-angle-right"></i> Duyệt kết quả</a>';
                }

                if ($object->canHandle()) {
                    $result = $result.' <a href="'. route('positionInventoryResult.show', $object->id) .'" class="dropdown-item"> <i class="fa fa-angle-right"></i> Xử lý </a>';
                }

                if ($object->canEdit()) {
                    $result = $result.' <a href="'.route('positionInventoryResult.edit', $object->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa</a>';
                    $result = $result.' <a href="'.route('positionInventoryResult.delete', $object->id).'" class="dropdown-item delete" title="Xóa"><i class="fa fa-angle-right"></i> Xóa</a>';
                }

                $result = $result.'<a href="'.route('positionInventoryResult.print', $object->id).'" title="In" class="dropdown-item show-barcode" target="_blank"><i class="fa fa-angle-right"></i>In</a>';
                $result = $result.'<a href="'.route('positionInventoryResult.export', $object->id).'" title="In" class="dropdown-item show-barcode"><i class="fa fa-angle-right"></i>Xuất excel</a>';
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
        $template = ReportTemplate::where('id', ReportTemplate::KIEM_KE_THEO_VI_TRI)->firstOrFail();
        $template = fillReport($template->template, $object->print_data_for_result);
        $template = clearNull($template);
        return view('print_landscape', compact('template'));
    }

    public function printList(Request $request) {
        $data = ThisModel::searchByFilter($request, 'result')->get();
        $result['CHI_TIET'] = ThisModel::printListDataForResults($data);
        $result['NGAY'] = Carbon::now()->format('d');
        $result['THANG'] = Carbon::now()->format('m');
        $result['NAM'] = Carbon::now()->format('Y');
        $template = ReportTemplate::where('id', ReportTemplate::DANH_SACH_PHIEU_KIEM_KE_THEO_VI_TRI)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function export(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        $result = $object->print_data_for_result;

        return (new PositionInventToryReport())
            ->forData($result)
            ->download('kiem_ke_theo_vi_tri_'.$object->code.'.xlsx');
    }

    public function exportList(Request $request) {
        $data = ThisModel::searchByFilter($request, 'result')->get();
        $result['CHI_TIET'] = ThisModel::printListDataForResults($data);
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Danh sách phiếu kiểm kê theo vị trí';

        return (new PositionInventoryReportList())
            ->forData($result)
            ->download('danh_sach_phieu_kiem_ke_theo_vi_tri.xlsx');
    }

    public function show(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $data = ThisModel::getDataForShow($id);
        if ($data->parent_id) {
            $data->parent_code = $data->parent->code;
        }
        return view($this->view.'.show', compact(['data', 'object']));
    }

    public function importExcel(Request $request, $id) {
        $validate = Validator::make(
            $request->all(),
            [
                'import_file' => 'required|file|mimes:xlsx,xls',
            ],
            [
                'import_file.required' => 'Không được để trống',
                'import_file.file' => 'Không hợp lệ',
                'import_file.mimes' => 'Không hợp lệ',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Import thất bại!";
            return Response::json($json);
        }
        DB::beginTransaction();
        try {
            $object = ThisModel::findOrFail($id);
            $import = new PositionInvetoryImport($object);

            Excel::import($import, $request->file('import_file'));

            DB::commit();

            $data = ThisModel::getDataForShow($id);
            $json->success = true;
            $json->message = 'Import thành công';

            $json->invalid_rows = ($import->getInvalidRows());
            $json->data = $data;

            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            $json->success = false;
            $json->message = "Đã có lỗi xảy ra!";
            return Response::json($json);
        }
    }

    public function store(Request $request) {
        $rule = [
            'warehouses' => 'required|array|min:1',
            'warehouses.*' => 'required|exists:warehouses,id',
            'filter' => 'required',
            'items' => 'required|array|min:1',
            'items.*.position_id' => 'required|exists:positions,id|distinct',
            'items.*.products' => 'required|array|min:1',
            'items.*.products.*.product_id' => 'required|exists:products,id',
            'items.*.products.*.companies' => 'required|array',
            'items.*.products.*.companies.*.company_id' => 'required',
            'items.*.products.*.companies.*.details' => 'required|array|min:1',
            'items.*.products.*.companies.*.details.*.import_lot_id' => 'required|exists:warehouse_import_lots,id',
            'items.*.products.*.companies.*.details.*.qty' => 'required|numeric|min:0|max:999999999',
            'items.*.products.*.companies.*.details.*.results' => 'required|array|min:1',
            'items.*.products.*.companies.*.details.*.results.*.unit_id' => 'required|exists:units,id',
            'items.*.products.*.companies.*.details.*.results.*.unit_coefficient' => 'required',
            'items.*.products.*.companies.*.details.*.results.*.qty' => 'required',
            'members' => 'required|array|min:1',
            'members.*.employee_id' => 'required|exists:employees,id|distinct',
            'members.*.role_id' => 'required|exists:roles,id',

        ];


        $requestData = $request->all();

        $requestData['items'] = json_decode($request->items, true);

        $validate = Validator::make(
            $requestData,
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Tạo thất bại!', $validate->errors());
        }

        DB::beginTransaction();
        try {
            $parent = PositionInventory::query()->find($request->parent_id);
            $object = new ThisModel();
            $object->note = $request->note;
            $object->parent_id = $request->parent_id;
            $object->type = ThisModel::KIEM_KE;
            $object->status = $request->status;
            $object->created_at = $parent ? $parent->created_at : Carbon::now();
            $object->code = randomString(20);

            $object->save();

            $object->generateCode();

            $object->warehouses()->sync($request->warehouses);

            $filter = json_decode($request->filter, true);
            if (!empty($filter)) {
                if (isset($filter['positions'])) {
                    $object->positions()->sync($filter['positions']);
                }
                if (isset($filter['houses'])) {
                    $object->houses()->sync($filter['houses']);
                }
                if (isset($filter['rows'])) {
                    $object->rows()->sync($filter['rows']);
                }
                if (isset($filter['spaces'])) {
                    $object->spaces()->sync($filter['spaces']);
                }
            }

            $object->syncItems(json_decode($request->items, true));
            $object->syncMembers($request->members);



            $parent = $object->parent;
            if ($parent) {
                $parent->status = ThisModel::DA_LAP_KIEM_KE;
                $parent->save();
            }


            // gửi thông báo
            // if ($object->status == ThisModel::DANG_KIEM) {
            //     $url = route('positionInventory.show', $object->id, false);
            //     NotificationHelper::sendNotifyWithPermission('Lập phiếu kiểm kê kho theo vị trí', $url, 'Bạn có 1 phiếu kế hoạch kiểm kê kho cần duyệt');
            // }

            DB::commit();
            return $this->responseSuccess('Tạo thành công');
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function edit ($id) {
        $object = ThisModel::query()->findOrFail($id);
        if (!$object->canEdit()) {
            return $this->responseErrors('Không có quyền');
        }
        $data = ThisModel::getDataForShow($id);
        $data->has_parent = !!$data->parent_id;
        return view($this->view.'.edit', compact(['data', 'object']));
    }

    public function update (Request $request, $id) {
        $rule = [
            'warehouses' => 'required|array|min:1',
            'warehouses.*' => 'required|exists:warehouses,id',
            'filter' => 'required',
            'items' => 'required|array|min:1',
            'items.*.position_id' => 'required|exists:positions,id|distinct',
            'items.*.products' => 'required|array|min:1',
            'items.*.products.*.product_id' => 'required|exists:products,id',
            'items.*.products.*.companies' => 'required|array',
            'items.*.products.*.companies.*.company_id' => 'required',
            'items.*.products.*.companies.*.details' => 'required|array|min:1',
            'items.*.products.*.companies.*.details.*.import_lot_id' => 'required|exists:warehouse_import_lots,id',
            'items.*.products.*.companies.*.details.*.qty' => 'required|numeric|min:0|max:999999999',
            'members' => 'required|array|min:1',
            'members.*.employee_id' => 'required|exists:employees,id|distinct',
            'members.*.role_id' => 'required|exists:roles,id',

        ];

        $requestData = $request->all();
        $requestData['items'] = json_decode($request->items, true);

        $validate = Validator::make(
            $requestData,
            $rule
        );


        if ($validate->fails()) {
            return $this->responseErrors('Thao tác thất bại!', $validate->errors());
        }

        DB::beginTransaction();
        try {
            $object = ThisModel::query()->findOrFail($id);
            $object->note = $request->note;
            $object->status = $request->status;
            $object->save();
            /** @var ThisModel $object  */

            $object->warehouses()->sync($request->warehouses);

            $filter = json_decode($request->filter, true);
            if (!empty($filter)) {
                if (isset($filter['positions'])) {
                    $object->positions()->sync($filter['positions']);
                }
                if (isset($filter['houses'])) {
                    $object->houses()->sync($filter['houses']);
                }
                if (isset($filter['rows'])) {
                    $object->rows()->sync($filter['rows']);
                }
                if (isset($filter['spaces'])) {
                    $object->spaces()->sync($filter['spaces']);
                }
            }

            $object->syncItems(json_decode($request->items, true));
            $object->syncMembers($request->members);

            $parent = $object->parent;
            if ($parent) {
                $parent->status = ThisModel::DA_LAP_KIEM_KE;
                $parent->save();
            }

            // gửi thông báo
            // if ($object->status == ThisModel::DANG_KIEM) {
            //     $url = route('positionInventory.show', $object->id, false);
            //     NotificationHelper::sendNotifyWithPermission('Lập phiếu kiểm kê kho theo vị trí', $url, 'Bạn có 1 phiếu kế hoạch kiểm kê kho cần duyệt');
            // }

            DB::commit();
            return $this->responseSuccess('Tạo thành công');
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function getListPosition(Request $request) {
        $position_ids = [];

        if (!empty($request->positions)) {
            $position_ids = array_merge($position_ids, $request->positions);
        }
        $position_has_stock = StockPosition::where('qty', '>', 0)->distinct('position_id')->pluck('position_id');
        $json = new stdClass();
        $json->success = true;
        $json->message = "Thành công";
        $data = Position::whereIn('id', $position_ids)->whereIn('id', $position_has_stock)
            ->with([
                'stock_positions' => function($q) {
                    $q->with([
                        'product' => function($q1) {
                            $q1->select(['id', 'name', 'code', 'model_id', 'brand_id'])
                                ->with([
                                    'model' => function($q2) {
                                        $q2->select(['id', 'name']);
                                    },
                                    'brand' => function ($q3) {
                                        $q3->select(['id', 'name']);
                                    },
                                    'units' => function($q) {
                                        $q->leftJoin('units', 'product_units.unit_id', '=', 'units.id')
                                            ->select(['units.name', 'product_units.*'])
                                            ->where('product_units.is_base', true);
                                    }
                                ]);
                        },
                        'details' => function($q1) {
                            $q1->with([
                                'lot' => function($q2) {
                                    $q2->select(['id', 'lot_number', 'company_id'])->where('qty', '>', 0);
                                }
                            ])
                            ->where('qty', '>', 0)
                            ->with([
                                'company' => function ($q3) {
                                    $q3->select(['id', 'code', 'name']);
                                }
                            ]);
                        },
                    ])->where('qty', '>', 0);
                },
                'warehouse' => function($q) {
                    $q->select(['id', 'name', 'code']);
                }
            ])
            ->select(['*', 'id as position_id'])
            ->orderBy('warehouse_id', 'ASC')
            ->get();
        $json->data = $data;
        return Response::json($json);
    }

    public function cancel($id) {
        $object = ThisModel::findOrFail($id);
        if(!$object->canCancel()) {
            $message = array(
                "message" => "Không thể hủy!",
                "alert-type" => "warning"
            );
            return redirect()->route('positionInventory.index')->with($message);
        }

        DB::beginTransaction();
        try {
            $object->status = 6;
            $object->save();

            $message = array(
                "message" => "Hủy thành công!",
                "alert-type" => "success"
            );

            DB::commit();
            return redirect()->route('positionInventory.index')->with($message);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function updateResult(Request $request, $id) {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canUpdateResult()) {
            $json->success = false;
            $json->mesage = "Bạn không có quyền cập nhật phiếu này";
            return Response::json($json);
        };
        $rule = [
            'items' => 'required|array|min:1',
            'items.*.position_id' => 'required|exists:positions,id|distinct',
            'items.*.products' => 'required|array|min:1',
            'items.*.products.*.product_id' => 'required|exists:products,id',
            'items.*.products.*.companies' => 'required|array',
            'items.*.products.*.companies.*.company_id' => 'required',
            'items.*.products.*.companies.*.details' => 'required|array|min:1',
            'items.*.products.*.companies.*.details.*.import_lot_id' => 'required|exists:warehouse_import_lots,id',
            'items.*.products.*.companies.*.details.*.qty' => 'required|numeric|min:0|max:999999999',
            'items.*.products.*.companies.*.details.*.results' => 'required|array|min:1',
            'items.*.products.*.companies.*.details.*.results.*.unit_id' => 'required|exists:units,id',
            'items.*.products.*.companies.*.details.*.results.*.unit_coefficient' => 'required',
            'items.*.products.*.companies.*.details.*.results.*.qty' => 'required',
            'items.*.products.*.companies.*.details.*.results.*.real_qty' => 'required|numeric',
            'items.*.products.*.companies.*.details.*.results.*.diff_qty' => 'required|numeric',

            'attachments.*' => 'required|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg',
        ];

        if ($object->attachments) {
            $rule['attachments'] = 'nullable';
        } else {
            $rule['attachments'] = 'required|array';
        }

        $requestData = $request->all();
        $requestData['items'] = json_decode($request->items, true);

        $validate = Validator::make(
            $requestData,
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Tạo thất bại!', $validate->errors());
        }

        DB::beginTransaction();
        try {
            foreach(json_decode($request->items, true) as $i) {
                foreach($i['products'] as $p) {
                    foreach($p['companies'] as $c) {
                        foreach($c['details'] as $d) {
                            foreach ($d['results'] as $r) {
                                if (isset($r['id'])) {
                                    $result = PositionInventoryItemProductDetailResult::where('id', $r['id'])
                                    ->firstOrFail();
                                    $result->real_qty = $r['real_qty'];
                                    $result->diff_qty = $r['diff_qty'];
                                    $result->note = $r['note'];
                                    $result->inventory_all = $r['inventory_all'] ?? 0;
                                    $result->save();
                                }
                            }
                        }
                    }
                }
            }

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'position_inventory_results');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }

            $object->status = ThisModel::KK_CHO_DUYET;
            $object->is_update_result = 1;
            $object->save();

            if ($object->status == ThisModel::KK_CHO_DUYET) {
                $url = route('positionInventoryResult.show', $object->id, false);
                NotificationHelper::sendNotifyWithPermission('Ban kiểm soát duyệt kết quả kiểm kê', $url, 'Bạn có 1 phiếu kiểm kê vị trí cần duyệt');
            }


            DB::commit();
            return $this->responseSuccess('Cập nhật thành công');
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function approve (Request $request, $id) {
        DB::beginTransaction();
        try {
            $object = ThisModel::query()->find($id);
            if (!$object->canApprove()) {
                return $this->responseErrors('Không có quyền');
            }
            $object->approver_id = auth()->user()->id;
            $object->approve_time = Carbon::now();
            $object->save();
            $results = PositionInventoryItemProductDetailResult::query()->where('position_inventory_id', $id)->get();
            $status = false;
            foreach ($results as $item) {
                if ($item->diff_qty < 0) {
                    $status = true;
                }
            }
            if ($status) {
                $object->status = ThisModel::KK_CHO_XU_LY;
                $object->comment = $request->comment;
                $object->save();

                // thông báo cho người xử lý
                $url = route('positionInventoryResult.show', $object->id, false);
                NotificationHelper::sendNotifyWithPermission('Xử lý phiếu kiểm kê vị trí', $url, 'Bạn có 1 phiếu kiểm kê vị trí cần xử lý');
            } else {
                $object->status = ThisModel::KK_HOAN_THANH;
                $object->comment = $request->comment;
                $object->save();

                // cập nhật về phiếu kế hoạch kiểm kê
                $parent = $object->parent;
                if ($parent) {
                    $parent->status = ThisModel::HOAN_THANH;
                    $parent->save();
                }
            }
            DB::commit();
            return $this->responseSuccess('Thao tác thành công!');
        } catch (Exception $e) {
            DB::rollback();
            return $this->responseErrors($e->getMessage());
        }

    }

    public function unApprove (Request $request, $id) {
        $object = PositionInventory::find($id);
        if (!$object->canApprove()) {
            return $this->responseErrors('Không có quyền!');
        }

        $rule = [
            'comment' => 'required',
        ];

        $validate = Validator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Tạo thất bại!', $validate->errors());
        }

        $object->status = PositionInventory::DANG_KIEM;
        $object->comment = $request->comment;
        $object->is_update_result = 0;
        $object->save();

        $url = route('positionInventoryResult.show', $object->id, false);
        NotificationHelper::sendNotify($object->created_by, $url, auth()->user()->fullname. ' đã từ chối duyệt phiếu kiểm kê vị trí của bạn');

        return $this->responseSuccess('Thao tác thành công!');
    }

    public function getDataForPositionTransfer ($id) {
        $object = PositionInventory::find($id);
        if (!$object->canTransfer()) {
            return $this->responseErrors('Không có quyền!');
        }
        $data = PositionInventory::getDataForTransfer($id);
        $warehouse_id = PositionInventoryHasWarehouse::query()->where('position_inventory_id', $id)->value('warehouse_id');
        foreach ($data as $item) {
            $product = Product::query()->find($item->product_id);
            $item->units = $product->units_info;
            $item->qty = abs($item->diff_qty);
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

    public function delete ($id) {
        DB::beginTransaction();
        try {
            $object = ThisModel::query()->find($id);
            if (!$object->canEdit()) {
                $message = array(
                    "message" => "Không thể xóa!",
                    "alert-type" => "warning"
                );
                return redirect()->back()->with($message);
            }
            PositionInventoryMember::query()->where('parent_id', $id)->delete();
            PositionInventoryHasWarehouse::query()->where('position_inventory_id', $id)->delete();
            PositionInventoryHasHouse::query()->where('position_inventory_id', $id)->delete();
            PositionInventoryHasPosition::query()->where('position_inventory_id', $id)->delete();
            PositionInventoryHasRow::query()->where('position_inventory_id', $id)->delete();
            PositionInventoryHasSpace::query()->where('position_inventory_id', $id)->delete();
            PositionInventoryItemProductDetailResult::query()->where('position_inventory_id', $id)->delete();
            $companies = PositionInventoryItemProductCompany::query()->where('position_inventory_id', $id)->get();
            foreach ($companies as $company) {
                PositionInventoryItemProductDetail::query()->where('position_inventory_item_product_company_id', $company->id)->delete();
                $company->delete();
            }
            $items = PositionInventoryItem::query()->where('parent_id', $id)->get();
            foreach ($items as $item) {
                PositionInventoryItemProduct::query()->where('parent_id', $item->id)->delete();
                $item->delete();
            }
            $object->delete();
            DB::commit();
            $message = array(
                "message" => "Xóa thành công!",
                "alert-type" => "success"
            );
            return redirect()->back()->with($message);
        } catch (Exception $e) {
            DB::rollback();
            throw new Exception($e);
        }

    }

    public function updateInventoryAll (Request $request, $id) {
        $object = ThisModel::query()->find($id);
        if (!$object->canHandle()) {
            return $this->responseErrors('Không có quyền!');
        }
        DB::beginTransaction();
        try {
            $result = PositionInventoryItemProductDetailResult::query()->find($request->result_id);
            if (!$result) {
                return $this->responseErrors('Không tìm thấy bản ghi phù hợp!');
            }
            $result->inventory_all = $request->inventory_all;
            $result->save();
            DB::commit();
            return $this->responseSuccess('Thao tác thành công!');
        } catch (Exception $e) {
            DB::rollback();
            throw new Exception($e);
        }
    }

    public function complete (Request $request, $id) {
        $object = ThisModel::query()->find($id);
        if (!$object->canHandle()) {
            return $this->responseErrors('Không có quyền!');
        }
        DB::beginTransaction();
        try {
            $object->status = ThisModel::KK_HOAN_THANH;
            $object->save();
            DB::commit();
            return $this->responseSuccess('Thao tác thành công!');
        } catch (Exception $e) {
            DB::rollback();
            throw new Exception($e);
        }
    }

}
