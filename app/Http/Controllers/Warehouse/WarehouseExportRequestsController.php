<?php

namespace App\Http\Controllers\Warehouse;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use App\Quotation;
use App\Contract;
use App\Employee;
use App\Model\Warehouse\Warehouse;
use App\Model\Warehouse\WarehouseExportRequest as ThisModel;
use App\Model\Warehouse\WarehouseExportRequestDetail;
use App\Model\Warehouse\ProductExportRequest;
use App\Model\Warehouse\JoinExportRequest;
use App\Model\Warehouse\SplitExportRequest;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;
use Validator;
use DB;
use \stdClass;
use Response;
use \Carbon\Carbon;
use App\Model\Common\ReportTemplate;
use App\CustomClasses\Report;
use App\Helpers\CmcS3Helper;
use Illuminate\Support\Facades\Redis;
use App\Model\Common\Notification;

class WarehouseExportRequestsController extends Controller
{
    protected $view = 'warehouse.warehouse_export_requests';
    // Tạo phiếu đề nghị xuất kho
    public function create(Request $request) {
        $employees = Employee::getEmployeeActive();
        $warehouses = Warehouse::getForSelect([Warehouse::THUONG, Warehouse::THANH_LY]);
        return view($this->view.'.create', compact(['employees', 'warehouses']));
    }

    public function index(Request $request) {
        $type = $request->get('type');
        return view($this->view.'.index', compact(['type']));
    }

    public function forWarehouse() {
        $created_by = ThisModel::leftJoin('employees', 'employees.id', '=', 'warehouse_export_requests.created_by')
            ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id', 'employee_infos.fullname as name'])
            ->distinct()
            ->get();
        $approver = ThisModel::leftJoin('employees', 'employees.id', '=', 'warehouse_export_requests.approver_id')
            ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id', 'employee_infos.fullname as name'])
            ->distinct()
            ->get();
        return view($this->view.'.forWarehouse', compact(['created_by', 'approver']));
    }

    // public function all() {
    //     return view($this->view.'.all', compact([]));
    // }

    // Hàm phân trang, search cho datatable
	public function searchData(Request $request)
	{
		$objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<a href="'.route('warehouseExportRequest.show', $object->id).'">'.$object->code.'</a>';
            })
            ->editColumn('product_export_request', function ($object) {
                if ($object->product_export_request) return '<a href="'.route('productExportRequest.show', $object->product_export_request->id).'">'.$object->product_export_request->code.'</a>';
                else if ($object->join_export_request) return '<a href="'.route('joinExportRequest.show', $object->join_export_request->id).'">'.$object->join_export_request->code.'</a>';
            })
            ->editColumn('requester', function ($object) {
                if ($object->product_export_request) return $object->product_export_request->employee_create->info->department->code.' - '.$object->product_export_request->employee_create->fullname;
                else if ($object->join_export_request) return $object->join_export_request->employee_create->info->department->code.' - '.$object->join_export_request->employee_create->fullname;
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y H:i");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('approver', function ($object) {
                return $object->approver ? $object->approver->fullname : '';
            })
            ->editColumn('received_time', function ($object) {
                if (!$object->received_time) return '';
                return Carbon::parse($object->received_time)->format("d/m/Y H:i");
            })
            ->editColumn('approved_time', function ($object) {
                if (!$object->approved_time) return '';
                return Carbon::parse($object->approved_time)->format("d/m/Y H:i");
            })
            ->addColumn('customer', function ($object) {
                $customer = $object->product_export_request ? $object->product_export_request->customer : null;
                if ($customer) return $customer->code . ' - ' . $customer->fullname;
                return '';
            })
            ->editColumn('status', function ($object) {
                if ($object->status == 1) {
                    return '<span class="bg-success status-span">Đang xuất kho</span>';
                } else if ($object->status == 2) {
                    return '<span class="bg-danger status-span">Chờ duyệt</span>';
                } else if ($object->status == 3) {
                    return '<span class="bg-danger status-span">Đang tạo</span>';
                } else if ($object->status == 4) {
                    return '<span class="bg-success status-span">Đã hạch toán</span>';
                } else if ($object->status == 5) {
                    return '<span class="bg-danger status-span">Đã hủy</span>';
                } else if ($object->status == 6) {
                    return '<span class="bg-success status-span">Đã xuất kho</span>';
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
                    $result = $result.' <a href="'.route('warehouseExportRequest.edit', $object->id).'" class="dropdown-item" title="Sửa đề nghị"><i class="fa fa-angle-right"></i> Sửa đề nghị</a>';
                }
                if ($object->canCancel()) {
                    $result = $result.' <a href="'.route('warehouseExportRequest.cancel', $object->id).'" class="dropdown-item delete" title="Hủy đề nghị"><i class="fa fa-angle-right"></i> Hủy đề nghị</a>';
                }
                if ($object->canApprove()) {
                    $result = $result.' <a href="'.route('warehouseExport.create').'?warehouse_export_request_id='.$object->id.'" class="dropdown-item" title="Tạo phiếu xuất kho"><i class="fa fa-angle-right"></i> Tạo phiếu xuất kho</a>';
                }
                if ($object->canCreateTransfer()) {
                    $result = $result.' <a href="'.route('warehouseTransfer.create').'?warehouse_export_request_id='.$object->id.'" class="dropdown-item" title="Tạo phiếu điều chuyển kho"><i class="fa fa-angle-right"></i> Tạo phiếu điều chuyển kho</a>';
                }
                $result = $result.' <a href="'.route('warehouseExportRequest.printMove', $object->id).'" class="dropdown-item" title="In bộ giấy tờ đi đường"><i class="fa fa-angle-right"></i> In bộ giấy tờ đi đường</a>';
                $result = $result.' <a href="'.route('warehouseExportRequest.print', $object->id).'" class="dropdown-item" title="In đề nghị"><i class="fa fa-angle-right"></i> In đề nghị</a>';
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'status', 'action', 'product_export_request'])
            ->addIndexColumn()
            ->make(true);
    }

    public function edit(Request $request, $id) {
        $req = ThisModel::findOrFail($id);
        if (!$req->canEdit()) return view('not_found');
        $employees = Employee::getEmployeeActive();
        $warehouses = Warehouse::getForSelect([Warehouse::THUONG, Warehouse::THANH_LY]);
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
            'status' => 'required|in:2,3',
            'note' => 'nullable|max:255',
            'warehouse_id' => 'required|exists:warehouses,id',
            'attachments' => 'nullable|array',
            'attachments.*' => 'required|file',

        ];

        if ($request->type == ThisModel::XUAT_GHEP) {
            $rule = array_merge($rule, [
                'join_export_request_id' => 'required|exists:join_export_requests,id',
            ]);
        } else if ($request->type == ThisModel::XUAT_TACH) {
            $rule = array_merge($rule, [
                'split_export_request_id' => 'required|exists:split_export_requests,id',
            ]);
        } else {
            $rule = array_merge($rule, [
                'product_export_request_id' => [
                    'required',
                    'exists:product_export_requests,id'
                ],
                'products' => 'required|array|min:1',
                'products.*.qty' => 'required|numeric|min:0|max:999999',
                'products.*.product_id' => 'required',
                'products.*.unit_id' => 'required',
            ]);
            if ($request->type == ThisModel::XUAT_BAN_HD_HANG) {
                $rule = array_merge($rule, [
                    'tabs' => 'required|array|min:1',
                    'tabs.*.firm_contract_tab_id' => 'required|exists:firm_contract_tabs,id',
                    'tabs.*.products' => 'required|array|min:1',
                    'tabs.*.products.*.qty' => 'required|numeric|min:0|max:999999',
                    'tabs.*.products.*.product_id' => 'required',
                    'tabs.*.products.*.unit_id' => 'required',
                    'tabs.*.products.*.need_export' => 'required',
                ]);
            }
        }

        $translate =
            [
                'join_export_request_id.required' => 'Bắt buộc phải chọn',
                'split_export_request_id.required' => 'Bắt buộc phải chọn',
                'product_export_request_id.required' => 'Bắt buộc phải chọn',
                'products.required' => 'Bắt buộc phải chọn',
                'products.array' => 'Không hợp lệ',
                'products.min' => 'Bắt buộc phải chọn',
                'products.*.qty.numeric' => 'Không hợp lệ',
                'products.*.qty.min' => 'Phải lớn hơn 0',
                'products.*.qty.max' => 'Không được vượt quá 6 chữ số',
                'products.*.qty.required' => 'Bắt buộc nhập',
                'note.max' => 'Không được vượt quá 255 ký tự',
                'warehouse_id.required' => 'Bắt buộc phải nhập',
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

       
        if (!$this->validateWarehouse($request->warehouse_id)) {
            $json->success = false;
            $json->message = "Không thể thao tác trên kho này!";
            return Response::json($json);
        }


        DB::beginTransaction();
        try {
            if ($request->type == ThisModel::XUAT_GHEP) {
                $parent = JoinExportRequest::where('id', $request->join_export_request_id)->firstOrFail();
            } else if ($request->type == ThisModel::XUAT_TACH) {
                $parent = SplitExportRequest::where('id', $request->split_export_request_id)->firstOrFail();
            } else {
                $parent = ProductExportRequest::where('id', $request->product_export_request_id)->firstOrFail();
            }

            if (!$parent->canApprove()) {
                $json->success = false;
                $json->message = "Không đủ quyền!";
                return Response::json($json);
            }

            if (!Auth::user()->can('Kế toán kho') || !Auth::user()->info->company_id == $parent->company_id) {
                $json->success = false;
                $json->message = "Không đủ quyền!";
                return Response::json($json);
            }

            $object = new ThisModel();
            $object->code = randomString(20);
            $object->type = $parent->type ? $parent->type : $request->type;
            if ($object->type == ThisModel::XUAT_GHEP) $object->join_export_request_id = $request->join_export_request_id;
            else if ($object->type == ThisModel::XUAT_TACH) $object->split_export_request_id = $request->split_export_request_id;
            else {
                $object->product_export_request_id = $request->product_export_request_id;
                $object->contract_id = $parent->contract_id;
                $object->service_contract_id = $parent->service_contract_id;
                $object->firm_contract_id = $parent->firm_contract_id;
                $object->wr_service_contract_id = $parent->wr_service_contract_id;
                $object->customer_id = $parent->customer_id;
                $object->customer_type = $parent->customer_type;
                $object->customer_name = $parent->customer_name;
                $object->customer_address = $parent->customer_address;
                $object->customer_mobile = $parent->customer_mobile;
                $object->customer_contact_phone = $parent->customer_contact_phone;
                $object->delivery_place = $parent->delivery_place;
                $object->gara_name = $parent->gara_name;
                $object->customer_contact_name = $parent->customer_contact_name;
                $object->contact_address = $parent->contact_address;
            }

            $object->department = Auth::user()->info->department->name;
            $object->employee_phone = Auth::user()->info->telephone;
            $object->employee_email = Auth::user()->info->email;
            $object->status = $request->status;
            if ($object->is_warehouse_transfer) {
                $object->warehouse_id = $parent->warehouse_id;
                $object->import_warehouse_id = $parent->import_warehouse_id;
            } else {
                if ($object->can_change_warehouse) {
                    $object->warehouse_id = $request->warehouse_id;
                } else {
                    $object->warehouse_id = $parent->warehouse_id;
                }
            }
            $object->note = $request->note;
            $object->is_complete = false;

            $object->bear_the_shipping = $request->bear_the_shipping;

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'warehouse_export_requests');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }

            $object->save();

            $object->generateCode();

            $product_valid = $object->validateProducts($request->products, ($request->tabs ?? []));
            if (!$product_valid->success) {
                DB::rollback();
                return Response::json($product_valid);
            }

            $object->syncProducts($request->products);
            if ($object->type == ThisModel::XUAT_BAN_HD_HANG || $object->type == ThisModel::XUAT_KM_HD_HANG ) {
                if ($request->tabs) {
                    $object->syncTabs($request->tabs);
                }
            }

            $json->success = true;

            $parent->approve();

            if ($object->status == 2) {
                $object->updateWarehouse();
                $json->message = "Đề nghị của bạn đã được gửi";

                $object->send();
            }

            if ($object->status == 3) {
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
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) {
            $json->success = false;
            $json->mesage = "Bạn không có quyền sửa đề nghị này";
            return Response::json($json);
        };

        $rule = [
            'status' => 'required|in:2,3',
            'note' => 'nullable|max:255',
            'warehouse_id' => 'required|exists:warehouses,id',
            // 'products.*.acc_warehouses' => 'required|array',
            // 'products.*.acc_warehouses.*.accounting_warehouse_id' => 'required|exists:accounting_warehouses,id',
            // 'products.*.acc_warehouses.*.qty' => 'required|numeric|min:0|max:999999999999',
        ];

        if ($request->type == ThisModel::XUAT_GHEP) {
            $rule = array_merge($rule, [
                'join_export_request_id' => 'required|exists:join_export_requests,id',
            ]);
        } else if ($request->type == ThisModel::XUAT_TACH) {
            $rule = array_merge($rule, [
                'split_export_request_id' => 'required|exists:split_export_requests,id',
            ]);
        } else {
            $rule = array_merge($rule, [
                'product_export_request_id' => [
                    'required',
                    'exists:product_export_requests,id'
                ],
                'products' => 'required|array|min:1',
                'products.*.qty' => 'required|numeric|min:0|max:999999',
                'products.*.product_id' => 'required',
                'products.*.unit_id' => 'required',
            ]);
            if ($object->type == ThisModel::XUAT_BAN_HD_HANG) {
                $rule = array_merge($rule, [
                    'tabs' => 'required|array|min:1',
                    'tabs.*.firm_contract_tab_id' => 'required|exists:firm_contract_tabs,id',
                    'tabs.*.products' => 'required|array|min:1',
                    'tabs.*.products.*.qty' => 'required|numeric|min:0|max:999999',
                    'tabs.*.products.*.product_id' => 'required',
                    'tabs.*.products.*.unit_id' => 'required',
                    'tabs.*.products.*.need_export' => 'required',
                ]);
            }
        }

        $translate = [
            'join_export_request_id.required' => 'Bắt buộc phải chọn',
            'product_export_request_id.required' => 'Bắt buộc phải chọn',
            'products.required' => 'Bắt buộc phải chọn',
            'products.array' => 'Không hợp lệ',
            'products.min' => 'Bắt buộc phải chọn',
            'products.*.qty.numeric' => 'Không hợp lệ',
            'products.*.qty.min' => 'Phải lớn hơn 0',
            'products.*.qty.max' => 'Không được vượt quá 6 chữ số',
            'products.*.qty.required' => 'Bắt buộc nhập',
            'note.max' => 'Không được vượt quá 255 ký tự',
            'warehouse_id.required' => 'Bắt buộc phải nhập',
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

        DB::beginTransaction();
        try {
            $object->department = Auth::user()->info->department->name;
            $object->employee_phone = Auth::user()->info->telephone;
            $object->employee_email = Auth::user()->info->email;
            $object->status = $request->status;
            if (!$object->is_warehouse_transfer) {
                if ($object->can_change_warehouse) {
                    $object->warehouse_id = $request->warehouse_id;
                }
            }
            $object->note = $request->note;
            $object->bear_the_shipping = $request->bear_the_shipping;
            $s3Client = new CmcS3Helper();
            if ($request->attachments) {
                $attachments = [$object->attachments];
                foreach ($request->file('attachments') as $index => $file) {
                    $result = $s3Client->putFile($file, 'warehouse_export_requests');
                    if ($result) array_push($attachments, $result);
                }
                $object->attachments = join(', ', $attachments);
            }

            $object->save();

            $product_valid = $object->validateProducts($request->products, $request->tabs);
            if (!$product_valid->success) {
                DB::rollback();
                return Response::json($product_valid);
            }

            $object->syncProducts($request->products);
            if ($object->type == ThisModel::XUAT_BAN_HD_HANG) {
                $object->syncTabs($request->tabs);
            }

            $json->success = true;
            if($object->status == 2) {
                $object->updateWarehouse();
                $json->message = "Đề nghị của bạn đã được gửi";

                $object->send();
            }

            if($object->status == 3) {
                $json->message = "Đề nghị của bạn đã được lưu. Bạn cần gửi để đề nghị được xử lý";
            }

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function getDataForWarehouseExport(Request $request, $id) {
        $json = new stdClass();
        $json->success = true;
        $object = ThisModel::findOrFail($id);
        if (!$object->canApprove()) {
            $json->success = false;
            $json->message = "Không thể chọn phiếu này";
        }
        $json->data = ThisModel::getDataForWarehouseExport($id);
        return Response::json($json);
    }

    public function print($id) {
        $object = ThisModel::where('id', $id)->firstOrFail();
        if (!$object->canView()) return view('not_found');
        $template = ReportTemplate::where('id', ReportTemplate::DE_NGHI_XUAT_KHO)->firstOrFail();
        $template = fillReport($template->template, $object->print_data);
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function printMove($id) {
        $object = ThisModel::where('id', $id)->firstOrFail();
        if (!$object->canView()) return view('not_found');
        $template = ReportTemplate::where('id', ReportTemplate::LENH_DIEU_DONG)->firstOrFail();
        $templatePXK = ReportTemplate::where('id', ReportTemplate::PHIEU_XUAT_KHO_DI_DUONG)->firstOrFail();
        $template = fillReport($template->template, $object->print_move_data);
        $template = clearNull($template);
        $templates = [$template];
        $url_pdf = $object->employee_create->info->company->attachment_passport ?? null;
        if($object->warehouse_id) {
            $templatePXK = fillReport($templatePXK->template, $object->print_pxk_data);
            $templatePXK = clearNull($templatePXK);
            array_push($templates, $templatePXK);
        }
        return view('printMulti', compact('templates', 'url_pdf'));
    }

    public function deny(Request $request, $id)
    {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canDeny()) {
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

        $object->comment = $request->comment;
        $object->status = 3;
        $object->save();

        $notification = new Notification();
        $notification->url = route("warehouseExportRequest.show", $object->id, false);
        $notification->content = Auth::user()->fullname.' vừa từ chối đề nghị xuất kho: <b>'.$object->code.'</b>';
        $notification->status = 0;
        $notification->receiver_id = $object->created_by;
        $notification->created_by = Auth::user()->id;

        $notification->save();

        Redis::publish("user_notification_".$object->created_by, messageFromNotification($notification));
        Redis::publish("thu_kho_only_".$object->warehouse_id, $object->activity_message);

        $json->success = true;
        $json->message = "Thao tác thành công!";
        return Response::json($json);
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

    public function validateWarehouse($warehouse) {
        $not_valid = Warehouse::where('id', $warehouse)->canNotNormalExport()->first();
        return !$not_valid;
    }

    // public function validateAccountingWarehouse ($products) {
    //     $status = true;
    //     foreach ($products as $item) {
    //         if ($item['qty'] > 0) {
    //             $acc_qty = 0;
    //             foreach ($item['acc_warehouses'] as $warehouse) {
    //                 $acc_qty += $warehouse['qty'] ?? 0;
    //             }
    //             if ($item['qty'] != $acc_qty) {
    //                 $status = false;
    //                 break;
    //             }
    //         }
    //     }
    //     return $status;

    // }
}
