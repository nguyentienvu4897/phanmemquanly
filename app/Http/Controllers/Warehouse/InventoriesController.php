<?php

namespace App\Http\Controllers\Warehouse;

use App\ExcelExports\InventoryExcelReport;
use App\ExcelImports\InventoryImport;
use App\Helpers\CmcS3Helper;
use App\Services\Inventory\InventoryService;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use App\Employee;
use App\Model\Warehouse\Inventory as ThisModel;
use App\Model\Warehouse\InventoryProductPositionDetail;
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
use App\Model\Product\Brand;
use App\Model\Product\Manufacture;
use App\Model\Product\Group;
use App\Model\Product\Origin;
use App\Model\Product\ProductModel;
use App\Model\Product\Scope;
use App\Model\Product\Chapter;
use App\Model\Product\JobGroup;
use App\Model\Product\JobCluster;
use App\Model\Product\Barcode;
use App\Model\Product\ProductGroupClassify;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use Validator;
use DB;
use \stdClass;
use Response;
use \Carbon\Carbon;
use App\Model\Common\ReportTemplate;
use App\CustomClasses\Report;
use App\Model\Common\Notification;;
use Illuminate\Support\Facades\Redis;
use Yajra\DataTables\DataTables;

class InventoriesController extends Controller
{
    protected $view = 'warehouse.inventories';
    public function create(Request $request) {
        $employees = Employee::where('status', 1)
            ->select(['id', 'employee_info_id'])
            ->with([
                'roles' => function($q) {
                    $q->select(['id', 'display_name']);
                },
                'info' => function($q) {
                    $q->select(['id', 'fullname', 'department_id'])
                        ->with([
                            'department' => function($q1) {
                                $q1->select(['id', 'name', 'code']);
                            }
                        ]);
                },
            ])
            ->get();
        return view($this->view.'.create', compact(['employees']));
    }

    public function index() {
        $created_by = ThisModel::leftJoin('employees', 'employees.id', '=', 'inventories.created_by')
            ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id', 'employee_infos.fullname as name'])
            ->distinct()
            ->get();
        $warehouse = Warehouse::select(['id', 'name', 'code'])->get();
        return view($this->view.'.index', compact(['created_by', 'warehouse']));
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
                return '<a href="'.route('inventory.show', $object->id).'">'.$object->code.'</a>';
            })
            ->addColumn('warehouse', function ($object) {
                return $object->warehouse_names;
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('status', function ($object) {
                if ($object->status == 1) {
                    return '<span class="bg-danger status-span">Chờ kho duyệt</span>';
                } else if ($object->status == 2) {
                    return '<span class="bg-danger status-span">Đang kiểm</span>';
                } else if ($object->status == 3) {
                    return '<span class="bg-danger status-span">Đang tạo</span>';
                } else if ($object->status == 5) {
                    return '<span class="bg-success status-span">Đang xử lý</span>';
                } else if ($object->status == 4) {
                    return '<span class="bg-success status-span">Hoàn thành</span>';
                }
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->canEdit()) {
                    $result = $result.' <a href="'.route('inventory.edit', $object->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa</a>';
                    $result = $result.' <a href="'.route('inventory.delete', $object->id).'" class="dropdown-item delete" title="Xóa"><i class="fa fa-angle-right"></i> Xóa</a>';
                }
                if ($object->canUpdateResult()) {
                    $result = $result.' <a href="'.route('inventory.updateResult', $object->id).'" class="dropdown-item" title="Cập nhật kết quả"><i class="fa fa-angle-right"></i> Cập nhật kết quả</a>';
                }
                if ($object->canChangeHandle() || $object->canTransferHandle()) {
                    $result = $result.' <a href="'.route('inventory.show', $object->id).'" class="dropdown-item" title="Xử lý"><i class="fa fa-angle-right"></i> Xử lý</a>';
                }
                $result = $result.'<a href="'.route('inventory.print', $object->id).'" title="In" class="dropdown-item show-barcode"><i class="fa fa-angle-right"></i>In</a>';
                $result = $result.'<a href="'.route('inventory.export', $object->id).'" title="In" class="dropdown-item show-barcode"><i class="fa fa-angle-right"></i>Xuất excel</a>';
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
        $template = ReportTemplate::where('id', ReportTemplate::KIEM_KE_KHO)->firstOrFail();
        $template = fillReport($template->template, $object->print_data);
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function export(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        list($table, $count) = (new InventoryService())->getTable4Excel($object);
        $data['CHI_TIET'] = $table;
        $data['CODE'] = $object->code;
        $data['COUNT'] = $count;
        $data['SO_PHIEU'] = $object->code;
        $data['NGAY_KIEM_KE'] = Carbon::parse($object->inventory_date)->format("d/m/Y");
        $data['KHO'] = $object->warehouse_names;
        $data['GHI_CHU'] = $object->note;
        $data['HEADER'] = \Auth::user()->info->company->header;

        return (new InventoryExcelReport())
            ->forData($data)
            ->download('kiem_ke_kho_theo_hang_hoa_'.$object->code.'.xlsx');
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
        $employees = Employee::where('status', 1)
            ->select(['id', 'employee_info_id'])
            ->with([
                'roles' => function($q) {
                    $q->select(['id', 'display_name']);
                },
                'info' => function($q) {
                    $q->select(['id', 'fullname', 'department_id'])
                        ->with([
                            'department' => function($q1) {
                                $q1->select(['id', 'name', 'code']);
                            }
                        ]);
                },
            ])
            ->get();
        return view($this->view.'.edit', compact(['data', 'object', 'employees']));
    }

    public function updateResult(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canUpdateResult()) return view('not_found');
        $data = ThisModel::getDataForShow($id);
        return view($this->view.'.updateResult', compact(['data', 'object']));
    }

    public function store(Request $request) {
        $rule = [
            'warehouses' => 'required|array|min:1',
            'warehouses.*' => 'required|exists:warehouses,id',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id|distinct',
            'products.*.positions' => 'required|array|min:1',
            'products.*.positions.*.position_id' => 'required|exists:positions,id',
            'products.*.positions.*.details' => 'required|array|min:1',
            'products.*.positions.*.details.*.import_lot_id' => 'required|exists:warehouse_import_lots,id',
            'products.*.positions.*.details.*.qty' => 'required|numeric|min:1|max:999999999',
            'members' => 'required|array|min:1',
            'members.*.employee_id' => 'required|exists:employees,id|distinct',
            'members.*.role_id' => 'required|exists:roles,id',
            'status' => 'required|in:2,3'
        ];

        $translate =
            [
                'warehouses.required' => 'Bắt buộc phải chọn',
                'warehouses.min' => 'Bắt buộc phải chọn',
                'products.required' => 'Bắt buộc phải chọn',
                'products.min' => 'Bắt buộc phải chọn',
                'members.required' => 'Bắt buộc phải chọn',
                'members.min' => 'Bắt buộc phải chọn',
                'members.*.employee_id.required' => 'Bắt buộc phải chọn',
                'members.*.role_id.required' => 'Bắt buộc phải chọn',
            ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo thất bại!";
            return Response::json($json);
        }
        if ($request->status == 2 && ThisModel::checkPending($request->products, $request->warehouses)) {
            $json->success = false;
            $json->message = "Còn phiếu nhập (hoặc xuất) chưa xử lý xong!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $object = new ThisModel();
            $object->note = $request->note;
            $object->status = $request->status;
            $object->inventory_date = Carbon::now();
            $object->code = randomString(20);

            $object->save();

            $object->generateCode();

            $object->warehouses()->sync($request->warehouses);
            $object->syncProducts($request->products);
            $object->syncMembers($request->members);

            $json->success = true;
            $json->message = "Tạo thành công";

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function update(Request $request, $id) {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) {
            $json->success = false;
            $json->mesage = "Bạn không có quyền sửa phiếu này";
            return Response::json($json);
        };
        $rule = [
            'warehouses' => 'required|array|min:1',
            'warehouses.*' => 'required|exists:warehouses,id',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id|distinct',
            'products.*.positions' => 'required|array|min:1',
            'products.*.positions.*.position_id' => 'required|exists:positions,id',
            'products.*.positions.*.details' => 'required|array|min:1',
            'products.*.positions.*.details.*.import_lot_id' => 'required|exists:warehouse_import_lots,id',
            'products.*.positions.*.details.*.qty' => 'required|numeric|min:1|max:999999999',
            'members' => 'required|array|min:1',
            'members.*.employee_id' => 'required|exists:employees,id|distinct',
            'members.*.role_id' => 'required|exists:roles,id',
            'status' => 'required|in:2,3'
        ];

        $translate =
            [
                'warehouses.required' => 'Bắt buộc phải chọn',
                'warehouses.min' => 'Bắt buộc phải chọn',
                'products.required' => 'Bắt buộc phải chọn',
                'products.min' => 'Bắt buộc phải chọn',
                'members.required' => 'Bắt buộc phải chọn',
                'members.min' => 'Bắt buộc phải chọn',
                'members.*.employee_id.required' => 'Bắt buộc phải chọn',
                'members.*.role_id.required' => 'Bắt buộc phải chọn',
            ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa thất bại!";
            return Response::json($json);
        }

        if ($request->status == 2 && ThisModel::checkPending($request->products, $request->warehouses)) {
            $json->success = false;
            $json->message = "Còn phiếu nhập (hoặc xuất) chưa xử lý xong!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $object->note = $request->note;
            $object->status = $request->status;
            $object->inventory_date = Carbon::now();
            $object->save();

            $object->warehouses()->sync($request->warehouses);
            $object->syncProducts($request->products);
            $object->syncMembers($request->members);

            $json->success = true;
            $json->message = "Sửa thành công";

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function storeResult(Request $request, $id) {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canUpdateResult()) {
            $json->success = false;
            $json->mesage = "Bạn không có quyền cập nhật phiếu này";
            return Response::json($json);
        };
        $rule = [
            'approver_id' => 'required|exists:employees,id',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id|distinct',
            'products.*.positions' => 'required|array|min:1',
            'products.*.positions.*.position_id' => 'required|exists:positions,id',
            'products.*.positions.*.details' => 'required|array|min:1',
            'products.*.positions.*.details.*.import_lot_id' => 'required|exists:warehouse_import_lots,id',
            'products.*.positions.*.details.*.qty' => 'required|numeric|min:1|max:999999999',
            'products.*.positions.*.details.*.real_qty' => 'required|numeric|min:0|max:999999999',
            'attachments.*' => 'required|file|mimes:pdf,png,jpg,jpeg',
        ];

        if (!$object->result_attachments) {
            $rule = array_merge($rule, [
                'attachments' => 'required|array|min:1',
            ]);
        }

        $translate =
            [
                'approver_id.required' => 'Bắt buộc phải nhập',
                'products.*.positions.*.details.*.real_qty.required' => 'Bắt buộc phải nhập',
                'attachments.required' => 'Bắt buộc phải chọn',
                'attachments.min' => 'Bắt buộc phải chọn',
                'attachments.*.required' => 'Bắt buộc phải chọn',
                'attachments.*.file' => 'Không hợp lệ',
                'attachments.*.mimes' => 'Không hợp lệ',
            ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {

            foreach($request->products as $p) {
                foreach($p['positions'] as $po) {
                    foreach($po['details'] as $d) {
                        $detail = InventoryProductPositionDetail::where('id', $d['id'])
                            ->where('import_lot_id', $d['import_lot_id'])
                            ->firstOrFail();
                        $detail->real_qty = $d['real_qty'];
                        $detail->save();
                    }
                }
            }

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'inventories');
                $results[] = $object->result_attachments;
                $object->result_attachments = join(', ', $results);
            }

            $object->approver_id = $request->approver_id;
            $object->status = 1;
            $object->save();

            $notification = new Notification();
            $notification->url = route("inventory.show", $object->id, false);
            $notification->content = Auth::user()->fullname." vừa gửi kết quả phiếu kiểm kho <b>".$object->code."</b>";
            $notification->status = 0;
            $notification->receiver_id = $object->approver_id;
            $notification->created_by = Auth::user()->id;

            $notification->save();

            Redis::publish("user_notification_".$object->approver_id, messageFromNotification($notification));

            $json->success = true;
            $json->message = "Cập nhật thành công";

            DB::commit();
            return Response::json($json);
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
            return redirect()->route('inventory.index')->with($message);
        }

        DB::beginTransaction();
        try {
            $object->removeFromDB();

            $message = array(
                "message" => "Xóa thành công!",
                "alert-type" => "success"
            );

            DB::commit();
            return redirect()->route('inventory.index')->with($message);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function stockApprove(Request $request, $id) {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canApprove()) {
            $json->success = false;
            $json->mesage = "Bạn không có quyền duyệt phiếu này";
            return Response::json($json);
        };

        $rule = [
            'approver_comment' => 'required_if:status,2',
            'status' => 'required|in:5,2'
        ];

        $translate =
            [
                'approver_comment.required_if' => 'Bắt buộc phải nhập',
            ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Thao tác thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {

            $object->approver_comment = $request->approver_comment;
            $object->status = $request->status;

            $object->save();

            $notification = new Notification();
            $notification->url = route("inventory.show", $object->id, false);
            if ($object->status == 2) $notification->content = Auth::user()->fullname." không duyệt kết quả phiếu kiểm kho <b>".$object->code."</b>";
            else if ($object->status == 5) $notification->content = Auth::user()->fullname." đã duyệt kết quả phiếu kiểm kho <b>".$object->code."</b>";
            $notification->status = 0;
            $notification->receiver_id = $object->created_by;
            $notification->created_by = Auth::user()->id;

            $notification->save();

            Redis::publish("user_notification_".$object->created_by, messageFromNotification($notification));

            $json->success = true;
            $json->message = "Thao tác thành công";

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function complete(Request $request, $id) {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canComplete()) {
            $json->success = false;
            $json->mesage = "Bạn không có quyền hoàn thành phiếu này";
            return Response::json($json);
        };

        $rule = [
            'comment' => 'required',
            'attachments' => 'nullable|array|min:0',
            'attachments.*' => 'required|file|mimes:pdf,png,jpg,jpeg',
        ];

        $translate =
            [
                'comment.required' => 'Bắt buộc phải nhập',
                'attachments.required' => 'Bắt buộc phải chọn',
                'attachments.min' => 'Bắt buộc phải chọn',
                'attachments.*.required' => 'Bắt buộc phải chọn',
                'attachments.*.file' => 'Không hợp lệ',
                'attachments.*.mimes' => 'Không hợp lệ',
            ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Thao tác thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'inventories');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }

            $object->comment = $request->comment;
            $object->status = 4;

            $object->save();

            $json->success = true;
            $json->message = "Thao tác thành công";

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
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
            $import = new InventoryImport($object);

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

}
