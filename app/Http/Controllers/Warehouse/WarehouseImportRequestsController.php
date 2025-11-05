<?php

namespace App\Http\Controllers\Warehouse;

use App\Employee;
use App\Http\Controllers\Controller;
use App\Model\Common\Notification;
use App\Model\Common\ReportTemplate;
use App\Model\Order\BuyContractProductDetail2;
use App\Model\Warehouse\ProductImportRequest;
use App\Model\Warehouse\ProductImportRequestDetail;
use App\Model\Warehouse\Warehouse;
use App\Model\Warehouse\WarehouseExportTab;
use App\Model\Warehouse\WarehouseImportRequest as ThisModel;
use App\Model\Warehouse\WarehouseImportRequestDetail;
use App\Model\Warehouse\WarehouseImportRequestDetailAccounting;
use App\Model\Warehouse\WarehouseImportRequestTab;
use App\Model\Warehouse\WarehouseImportRequestTabProduct;
use App\Model\Warehouse\WarehouseImportRequestVersion;
use Auth;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;
use Response;
use stdClass;
use Validator;
use Yajra\DataTables\DataTables;

class WarehouseImportRequestsController extends Controller
{
    protected $view = 'warehouse.warehouse_import_requests';
    // Tạo phiếu đề nghị nhập kho
    public function create(Request $request) {
        $employees = Employee::getAll();
        // $warehouses = Auth::user()->accounting_warehouses;
        $warehouses = Warehouse::getByCompany();
        return view($this->view.'.create', compact(['employees', 'warehouses']));
    }

    public function index(Request $request) {
        $created_by = ThisModel::leftJoin('employees', 'employees.id', '=', 'warehouse_import_requests.created_by')
            ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id', 'employee_infos.fullname as name'])
            ->distinct()
            ->get();
        $approver = ThisModel::leftJoin('employees', 'employees.id', '=', 'warehouse_import_requests.approver_id')
            ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id', 'employee_infos.fullname as name'])
            ->distinct()
            ->get();
        $supplier = ThisModel::where('supplier_id', '!=', null)
            ->leftJoin('customers', 'customers.id', '=', 'warehouse_import_requests.supplier_id')
            ->select(['customers.id', 'customers.fullname as name'])
            ->distinct()
            ->get();
        $warehouses = Warehouse::all();
        $type = $request->type ?? 'index';
        return view($this->view.'.index', compact(['created_by', 'approver', 'supplier', 'warehouses', 'type']));
    }

    public function forWarehouse() {
        $created_by = ThisModel::leftJoin('employees', 'employees.id', '=', 'warehouse_import_requests.created_by')
            ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id', 'employee_infos.fullname as name'])
            ->distinct()
            ->get();
        $approver = ThisModel::leftJoin('employees', 'employees.id', '=', 'warehouse_import_requests.approver_id')
            ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id', 'employee_infos.fullname as name'])
            ->distinct()
            ->get();
        $supplier = ThisModel::where('supplier_id', '!=', null)
            ->leftJoin('customers', 'customers.id', '=', 'warehouse_import_requests.supplier_id')
            ->select(['customers.id', 'customers.fullname as name'])
            ->distinct()
            ->get();
        $warehouses = Warehouse::all();
        return view($this->view.'.forWarehouse', compact(['created_by', 'approver', 'supplier', 'warehouses']));
    }

    public function all() {
        return view($this->view.'.all', compact([]));
    }

    // Hàm phân trang, search cho datatable
	public function searchData(Request $request)
	{
		$objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<a href="'.route('warehouseImportRequest.show', $object->id).'">'.$object->code.'</a>';
            })
            ->editColumn('product_import_request', function ($object) {
                return $object->product_import_request ? '<a href="'.route('productImportRequest.show', $object->product_import_request_id).'">'.$object->product_import_request->code.'</a>' : '';
            })
            ->editColumn('supplier', function ($object) {
                return $object->supplier ? $object->supplier->fullname : '';
            })
            ->editColumn('requester', function ($object) {
                if ($object->product_import_request) {
                    if ($object->product_import_request->type == 7) {
                        return  $object->product_import_request->product_export_request->employee_create->info->department->code.' - '.$object->product_import_request->product_export_request->employee_create->fullname;
                    } else {
                        return $object->product_import_request->employee_create->info->department->code.' - '.$object->product_import_request->employee_create->fullname;
                    }
                }
                return '';
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y H:i");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('approver', function ($object) {
                if ($object->approver){
                    return $object->approver->fullname;
                } else {
                    return '';
                }
            })
            ->editColumn('received_time', function ($object) {
                if (!$object->received_time) return '';
                return Carbon::parse($object->received_time)->format("d/m/Y H:i");
            })
            ->editColumn('approved_time', function ($object) {
                if (!$object->approved_time) return '';
                return Carbon::parse($object->approved_time)->format("d/m/Y H:i");
            })
            ->editColumn('status', function ($object) {
                if ($object->status == 1) {
                    return '<span class="bg-success status-span">Đang nhập kho</span>';
                } else if ($object->status == 2) {
                    return '<span class="bg-danger status-span">Chờ duyệt</span>';
                } else if ($object->status == 3) {
                    return '<span class="bg-danger status-span">Đang tạo</span>';
                } else if ($object->status == 4) {
                    return '<span class="bg-success status-span">Đã hạch toán</span>';
                } else if ($object->status == 5) {
                    return '<span class="bg-danger status-span">Đã hủy</span>';
                } else if ($object->status == 6) {
                    return '<span class="bg-success status-span">Đã nhập kho</span>';
                } else if ($object->status == 7) {
                    return '<span class="bg-success status-span">Đang hạch toán</span>';
                }
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->canEdit()) {
                    $result = $result.' <a href="'.route('warehouseImportRequest.edit', $object->id).'" class="dropdown-item" title="Sửa đề nghị"><i class="fa fa-angle-right"></i> Sửa đề nghị</a>';
                }
                if ($object->canCancel()) {
                    $result = $result.' <a href="'.route('warehouseImportRequest.cancel', $object->id).'" class="dropdown-item delete" title="Hủy đề nghị"><i class="fa fa-angle-right"></i> Hủy đề nghị</a>';
                }
                if ($object->canApprove()) {
                    $result = $result.' <a href="'.route('warehouseImport.create').'?warehouse_import_request_id='.$object->id.'" class="dropdown-item" title="Tạo phiếu nhập kho"><i class="fa fa-angle-right"></i> Tạo phiếu nhập kho</a>';
                }
                $result = $result.' <a href="'.route('warehouseImportRequest.print', $object->id).'" class="dropdown-item" title="In đề nghị"><i class="fa fa-angle-right"></i> In đề nghị</a>';
                $result = $result.' <a href="'.route('warehouseImportRequest.history', $object->id).'" class="dropdown-item" title="Lịch sử phiếu"><i class="fa fa-angle-right"></i> Lịch sử phiếu</a>';
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'product_import_request', 'status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    public function edit(Request $request, $id) {
        $req = ThisModel::findOrFail($id);
        if (!$req->canEdit()) return view('not_found');
        $employees = Employee::getAll();
        $warehouses = Warehouse::getByCompany();
        $data = ThisModel::getDataForEdit($id);
        return view($this->view.'.edit', compact(['data', 'employees', 'warehouses']));
    }

    public function show(Request $request, $id) {
        $req = ThisModel::findOrFail($id);
        if (!$req->canView()) return view('not_found');
        $data = ThisModel::getDataForShow($id);
        return view($this->view.'.show', compact(['data', 'req']));
    }

    public function store(Request $request) {
        $rule = [
            'product_import_request_id' => [
                'required',
                'exists:product_import_requests,id'
            ],
            'status' => 'required|in:2,3',
            'note' => 'nullable|max:255',
            'warehouse_id' => 'required|exists:warehouses,id',
        ];

        $translate =
            [
                'product_import_request_id.required' => 'Bắt buộc phải chọn',
                'note.max' => 'Không được vượt quá 255 ký tự',
                'warehouse_id.required' => 'Bắt buộc phải nhập'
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

        $parent = ProductImportRequest::where('id', $request->product_import_request_id)->firstOrFail();
        if (!$parent->canApprove()) {
            $json->success = false;
            $json->message = "Không có quyền!";
            return Response::json($json);
        }

        if (!Auth::user()->can('Kế toán kho')) {
            $json->success = false;
            $json->message = "Không đủ quyền!";
            return Response::json($json);
        }

        if (!$this->validateWarehouse($request->warehouse_id)) {
            $json->success = false;
            $json->message = "Không thể thao tác trên kho này!";
            return Response::json($json);
        }



        DB::beginTransaction();
        try {
            $import_request = new ThisModel();
            $import_request->code = randomString(20);
            $import_request->type = $parent->type;
            $import_request->contract_id = $parent->contract_id;
            $import_request->service_contract_id = $parent->service_contract_id;
            $import_request->wr_service_contract_id = $parent->wr_service_contract_id;
            $import_request->firm_contract_id = $parent->firm_contract_id;
            $import_request->firm_contract_tab_id = $parent->firm_contract_tab_id;
            $import_request->customer_id = $parent->customer_id;
            $import_request->product_import_request_id = $request->product_import_request_id;
            $import_request->supplier_id = $parent->supplier_id;
            $import_request->department = Auth::user()->info->department->name;
            $import_request->employee_phone = Auth::user()->info->telephone;
            $import_request->employee_email = Auth::user()->info->email;
            $import_request->note = $request->note;
            if ($import_request->is_warehouse_transfer) {
                $import_request->warehouse_id = $parent->warehouse_id;
            } else {
                $import_request->warehouse_id = $request->warehouse_id;
            }
            $import_request->status = $request->status;
            $import_request->save();

            $import_request->generateCode();

            $import_request->syncProduct($request->products);

            $tabs = $parent->tabs()->with(['products' => function ($q) {
                $q->where('qty', '>', 0);
            }])->get();
            foreach ($tabs as $key => $tab) {
                if (!count($tab->products)) {
                    unset($tabs[$key]);
                }
            }
            foreach ($tabs as $tab) {
                $t = new WarehouseImportRequestTab();
                $t->parent_id = $import_request->id;
                $t->firm_contract_id = $tab->firm_contract_id;
                $t->firm_contract_tab_id = $tab->firm_contract_tab_id;
                $t->name = $tab->name;
                $t->save();
                $t->syncTabProducts($tab->products);
            }

            $json->success = true;

            $parent->approve();

            if($import_request->status == 2) {
                $json->message = "Đề nghị của bạn đã được gửi";

                $import_request->send();

                $product_import_request = ProductImportRequest::findOrFail($import_request->product_import_request_id);
                if ($product_import_request && $product_import_request->warehouse_id != $import_request->warehouse_id) {
                    $product_import_request->warehouse_id = $import_request->warehouse_id;

                    $product_import_request->save();
                }
            }

            if($import_request->status == 3) {
                $json->message = "Đề nghị của bạn đã được lưu. Bạn cần gửi để đề nghị được xử lý";
            }


            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function update(Request $request, $id) {
        $json = new stdClass();
        $import_request = ThisModel::findOrFail($id);
        if (!$import_request->canEdit($import_request)) {
            $json->success = false;
            $json->mesage = "Bạn không có quyền sửa đề nghị này";
            return Response::json($json);
        };
        $rule = [
            'status' => 'required|in:2,3',
            'note' => 'nullable|max:255',
            'warehouse_id' => 'required|exists:warehouses,id',
        ];

        $translate =
            [
                'note.max' => 'Không được vượt quá 255 ký tự',
                'warehouse_id.required' => 'Bắt buộc phải nhập'
            ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo yêu cầu thất bại!";
            return Response::json($json);
        }

        if (!$this->validateWarehouse($request->warehouse_id)) {
            $json->success = false;
            $json->message = "Không thể thao tác trên kho này!";
            return Response::json($json);
        }

        // if (!$this->validateAccountingWarehouse($request->products)) {
        //     $json->success = false;
        //     $json->message = "Số lượng đề nghị kho kế toán không khớp!";
        //     return Response::json($json);
        // }

        DB::beginTransaction();
        try {
            $warehouse = Warehouse::find($request->warehouse_id);
            $import_request->status = $request->status;
            $import_request->note = $request->note;
            if (!$import_request->is_warehouse_transfer) {
                $import_request->warehouse_id = $request->warehouse_id;
            }
            $import_request->approver_id = $warehouse->stocker_id;
            $import_request->department = Auth::user()->info->department->name;
            $import_request->employee_phone = Auth::user()->info->telephone;
            $import_request->employee_email = Auth::user()->info->email;
            $import_request->save();


            $import_request->syncProduct($request->products);

            $json->success = true;
            if($import_request->status == 2) {
                $json->message = "Đề nghị của bạn đã được gửi";

                $import_request->send();

                $product_import_request = ProductImportRequest::findOrFail($import_request->product_import_request_id);
                if ($product_import_request->type == 11 && $product_import_request->warehouse_id != $import_request->warehouse_id) {
                    $product_import_request->warehouse_id = $import_request->warehouse_id;

                    $product_import_request->save();
                }
            }

            if($import_request->status == 3) {
                $json->message = "Đề nghị của bạn đã được lưu. Bạn cần gửi để đề nghị được xử lý";
            }

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function print($id) {
        $object = ThisModel::where('id', $id)->firstOrFail();
        if (!$object->canView()) return view('not_found');
        $template = ReportTemplate::where('id', ReportTemplate::DE_NGHI_NHAP_KHO)->firstOrFail();
        $template = fillReport($template->template, $object->print_data);
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function getDataForWarehouseImport(Request $request, $id) {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canApprove()) {
            $json->success = false;
            $json->message = "Không thể chọn phiếu này";
            return Response::json($json);
        }
        $json->success = true;
        $json->data = ThisModel::getDataForWarehouseImport($id);
        return Response::json($json);
    }

    public function deny(Request $request, $id)
    {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canApprove()) {
            $json->success = false;
            $json->message = "Không đủ quyền!";
            return Response::json($json);
        }
        $rule = [
            'comment' => 'required|max:255'
        ];

        $translate =
            [
                'comment.required' => 'Bắt buộc phải nhập',
                'comment.max' => 'Không được vượt quá 255 ký tự'
            ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Thao tác thất bại!";
            return Response::json($json);
        }
        DB::beginTransaction();
        try {
            $object->rejected_time = Carbon::now();
            $object->approver_id = Auth::user()->id;
            $object->comment = $request->comment;
            $object->status = 3;
            $object->save();

            $notification = new Notification();
            $notification->url = route("warehouseImportRequest.show", $object->id, false);
            $notification->content = Auth::user()->fullname.' vừa từ chối đề nghị nhập kho: <b>'.$object->code.'</b>';
            $notification->status = 0;
            $notification->receiver_id = $object->created_by;
            $notification->created_by = Auth::user()->id;

            $notification->save();

            Redis::publish("user_notification_".$object->created_by, messageFromNotification($notification));
            Redis::publish("thu_kho_only_".$object->warehouse_id, $object->activity_message);

            $json->success = true;
            $json->message = "Thao tác thành công!";
            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function cancel($id)
    {
        $object = ThisModel::findOrFail($id);

        DB::beginTransaction();
        try {
            if ($object->canCancel()) {
                $object->cancel();
                $message = array(
                    "message" => "Hủy thành công!",
                    "alert-type" => "success"
                );
            } else {
                $message = array(
                    "message" => "Không thể hủy!",
                    "alert-type" => "warning"
                );
            }

            DB::commit();
            return redirect()->back()->with($message);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function history($id)
    {
        $object = ThisModel::findOrFail($id);

        $versions = WarehouseImportRequestVersion::where('warehouse_import_request_id', $id)
            ->select(['id', 'created_at as time', 'warehouse_import_request_id', 'employee_id'])
            ->with([
                'histories',
                'user' => function($q) {
                    $q->with([
                        'info' => function($q1) {
                            $q1->select(['id', 'fullname', 'image']);
                        }
                    ])->select(['id', 'employee_info_id', 'image']);
                }
            ])
            ->orderBy('id', 'DESC')
            ->get();

        return view($this->view.'.history',  compact(['versions', 'object']));
    }

    public function validateWarehouse($warehouse) {
        $not_valid = Warehouse::where('id', $warehouse)->canNotNormalExport()->first();
        return !$not_valid;
    }

}
