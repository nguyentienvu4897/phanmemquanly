<?php

namespace App\Http\Controllers\Warehouse;

use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\ProjectContract;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use App\Contract;
use App\ExcelExports\ProductPrepickRequestExcel;
use App\Model\Sale\ServiceContract;
use App\Model\Sale\Customer;
use Illuminate\Support\Facades\Redis;
use App\Model\Warehouse\ProductPrepickRequest as ThisModel;
use App\Model\Warehouse\ProductPrepickRequest;
use App\Model\Warehouse\ProductPrepickRequestDetail;
use App\Model\Warehouse\Warehouse;
use Yajra\DataTables\DataTables;
use Validator;
use DB;
use \stdClass;
use Response;
use \Carbon\Carbon;
use App\Model\Common\Config;
use App\Model\Common\ReportTemplate;
use App\Model\Common\Notification;
use App\Helpers\CmcS3Helper;
use App\Model\Warehouse\ProductImportDirectDetail;
use App\Model\Warehouse\WarehousePrepickRequest;
use App\Model\Warehouse\WarehousePrepickRequestDetail;
use App\Http\Traits\ResponseTrait;
use App\Helpers\NotificationHelper;
use App\Model\Customers\WrServiceContract;
use Illuminate\Support\Facades\Validator as FacadesValidator;

class ProductPrepickRequestsController extends Controller
{
    use ResponseTrait;

    protected $view = 'warehouse.product_prepick_requests';

    public function index() {
        $created_by = ProductPrepickRequest::leftJoin('employees', 'employees.id', '=', 'product_prepick_requests.created_by')
            ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id', 'employee_infos.fullname as name'])
            ->distinct()
            ->get();
        $approver = ProductPrepickRequest::where('approver_id', '!=', null)
            ->leftJoin('employees', 'employees.id', '=', 'product_prepick_requests.approver_id')
            ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id', 'employee_infos.fullname as name'])
            ->distinct()
            ->get();
        return view($this->view.'.index', compact(['created_by', 'approver']));
    }

    public function forAccounting() {
        $created_by = ProductPrepickRequest::leftJoin('employees', 'employees.id', '=', 'product_prepick_requests.created_by')
            ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id', 'employee_infos.fullname as name'])
            ->distinct()
            ->get();
        $approver = ProductPrepickRequest::where('approver_id', '!=', null)
            ->leftJoin('employees', 'employees.id', '=', 'product_prepick_requests.approver_id')
            ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id', 'employee_infos.fullname as name'])
            ->distinct()
            ->get();
        return view($this->view.'.forAccounting', compact(['created_by', 'approver']));
    }

    public function all() {
        return view($this->view.'.all', compact([]));
    }

    // Hàm phân trang, search cho datatable
	public function searchData(Request $request)
	{
		$objects = ProductPrepickRequest::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<a href="'.route('productPrepickRequest.show', $object->id).'">'.$object->code.'</a>';
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('request_type', function ($object) {
                $type = array_find_el(ProductPrepickRequest::TYPES, function ($item) use ($object) {
                    return $item['id'] == $object->type;
                });
                return $type['name'];
            })
            ->editColumn('contract', function ($object) {
                if ($object->contractable) return $object->contractable->link;
                return '';
            })
            ->editColumn('approver', function ($object) {
                if ($object->approver){
                    return $object->approver->fullname;
                } else {
                    return '';
                }
            })
            ->editColumn('approved_time', function ($object) {
                if (!$object->approved_time) return '';
                return Carbon::parse($object->approved_time)->format("d/m/Y");
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, ProductPrepickRequest::STATUSES);
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->canEdit()) {
                    $result = $result.' <a href="'.route('productPrepickRequest.edit', $object->id).'" class="dropdown-item" title="Sửa yêu cầu"><i class="fa fa-angle-right"></i> Sửa yêu cầu</a>';
                }
                if ($object->canApprove()) {
                    $result = $result.' <a href="'.route('warehousePrepickRequest.create').'?product_prepick_request_id='.$object->id.'" class="dropdown-item" title="Tạo phiếu xuất giữ"><i class="fa fa-angle-right"></i> Tạo phiếu xuất giữ</a>';
                }
                if ($object->canManagerApprove() || $object->canBoardOfManagerApprove()) {
                    $result = $result.' <a href="'.route('productPrepickRequest.show', $object->id).'" class="dropdown-item" title="Duyệt yêu cầu"><i class="fa fa-angle-right"></i> Duyệt</a>';
                }
                if ($object->canEdit()) {
                    $result .= '&nbsp'.'<a href="'. route('productPrepickRequest.delete', $object->id) .'" title="Xóa" class="dropdown-item delete"><i class="fa fa-angle-right"></i> Xóa</a>';
                }
                $result = $result.' <a href="'.route('productPrepickRequest.print', $object->id).'" class="dropdown-item" title="In yêu cầu" target="_blank"><i class="fa fa-angle-right"></i> In yêu cầu</a>';

                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'status', 'action', 'contract'])
            ->addIndexColumn()
            ->make(true);
	}

    public function create(Request $request) {
        $customers = Customer::where('status', 1)->select(['id', 'fullname as name'])->get();
        $warehouses = Auth::user()->warehouses_of_company;
        return view($this->view.'.create', compact(['customers', 'warehouses']));
    }

    public function edit(Request $request, $id) {
        $req = ProductPrepickRequest::findOrFail($id);
        if (!$req->canEdit()) return view('not_found');
        $data = ProductPrepickRequest::getDataForEdit($id);
        $warehouses = Auth::user()->warehouses_of_company;
        return view($this->view.'.edit', compact(['data', 'warehouses']));
    }

    public function show(Request $request, $id) {
        $req = ProductPrepickRequest::findOrFail($id);
        if (!$req->canView()) return view('not_found');
        $data = ProductPrepickRequest::getDataForShow($id);
        $warehouses = Auth::user()->warehouses_of_company;
        return view($this->view.'.show', compact(['req', 'data', 'warehouses']));
    }

    public function store(Request $request) {
        $rule = [
            'type' => 'required|in:1,2,3,4,5,99',
            'status' => 'required|in:6,3',
            'products' => 'required|array|min:1',
            'products.*.qty' => 'required|numeric|max:999999',
            'expire_date' => 'required|date|after:today',
            'attachments' => 'required_if:type,99|array|min:1',
            'attachments.*' => 'required|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg|max:13048',
        ];
        if (in_array($request->type, [ThisModel::XUAT_GIU_THUONG, ThisModel::XUAT_GIU_KM, ThisModel::XUAT_GIU_DV, ThisModel::XUAT_GIU_DA, ThisModel::XUAT_GIU_HANG])) {
            $rule = array_merge($rule, [
                'contractable_id' => 'required',
                'contractable_type' => 'required'
            ]);

        }

		if ($request->type == ThisModel::XUAT_GIU_KHAC) {
            $rule = array_merge($rule, [
                'customer_id' => 'required|exists:customers,id',
				'note' => 'required|max:255',
            ]);
        }

        $translate =
            [
                'type.required' => 'Bắt buộc phải chọn',
                'products.required' => 'Bắt buộc phải chọn',
                'products.array' => 'Không hợp lệ',
                'products.min' => 'Bắt buộc phải chọn',
                'products.*.qty.numeric' => 'Không hợp lệ',
                'products.*.qty.min' => 'Phải lớn hơn 0',
                'products.*.qty.max' => 'Không được vượt quá 6 chữ số',
                'products.*.qty.required' => 'Bắt buộc nhập',
                'note.max' => 'Không được vượt quá 255 ký tự',
                'expire_date.required' => 'Bắt buộc phải nhập',
                'expire_date.date' => 'Không hợp lệ',
                'expire_date.after' => 'Phải nhập ngày tương lai',
                'attachments.*.required' => 'Bắt buộc phải chọn',
                'attachments.*.file' => 'Không hợp lệ',
                'attachments.*.max' => 'File không lớn hơn 13 MB',
                'attachments.*.mimes' => 'Chỉ nhận file .pdf, .png, .jpg, .docx, .doc, .xls, .xlsx, .jpeg',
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
            $json->message = "Tạo yêu cầu thất bại!";
            return Response::json($json);
        }

        if ($request->type == ThisModel::XUAT_GIU_THUONG | $request->type == ThisModel::XUAT_GIU_KM) {
            $parent = Contract::where('id', $request->contractable_id)->firstOrFail();
            if (!$parent->canProductPrepick()) {
                $json->success = false;
                $json->message = "Chưa thể xuất giữ cho hợp đồng này!";
                return Response::json($json);
            }
        }

        if ($request->type == ThisModel::XUAT_GIU_DV) {
            $parent = WrServiceContract::where('id', $request->contractable_id)->firstOrFail();
            if (!$parent->canProductPrepick()) {
                $json->success = false;
                $json->message = "Chưa thể xuất giữ cho hợp đồng này!";
                return Response::json($json);
            }
        }

        if ($request->type == ThisModel::XUAT_GIU_DA) {
            $parent = ProjectContract::where('id', $request->contractable_id)->firstOrFail();
            if (!$parent->canProductPrepick()) {
                $json->success = false;
                $json->message = "Chưa thể xuất giữ cho hợp đồng này!";
                return Response::json($json);
            }
        }

        if ($request->type == ThisModel::XUAT_GIU_HANG) {
            $parent = FirmContract::query()->where('id', $request->contractable_id)->firstOrFail();
            if (!$parent->canProductPrepick()) {
                $json->success = false;
                $json->message = "Chưa thể xuất giữ cho hợp đồng này!";
                return Response::json($json);
            }
        }

        $config = Config::getConfig();
        $add_days = $request->type == 4 ? $config->max_prepick_date_project_contract : $config->max_prepick_date;
        $max_prepick = Carbon::now()->addDays($add_days);
        if ($request->expire_date > $max_prepick) {
            $json->success = false;
            $json->message = "Không thể giữ quá ".$max_prepick->format('d/m/Y');
            return Response::json($json);
        }

        $filter = array_filter($request->products, function ($p) {
            return $p['qty'] > 0;
        });
        if (count($filter) == 0) {
            $json->success = false;
            $json->message = 'SL đề nghị tất cả = 0. Không hợp lệ!';
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $object = new ProductPrepickRequest();
            $object->code = randomString(20);
            $object->type = $request->type;
            $object->contractable_id = $request->contractable_id;
            $object->contractable_type = $request->contractable_type;
            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'product_prepick_requests');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }
            $object->save();

			if ($object->type != ThisModel::XUAT_GIU_KHAC) {
				$object->customer_id = $parent->customer_id;
				$object->customer_type = $parent->customer_type;
				$object->customer_name = $parent->customer_name;
				$object->customer_address = $parent->customer_address;
				$object->delivery_place = $parent->delivery_place;
				$object->customer_contact_phone = $parent->customer_contact_phone;
				$object->customer_mobile = $parent->customer_mobile;
				$object->gara_name = $parent->gara_name;
				$object->customer_contact_name = $parent->customer_contact_name;
				$object->contact_address = $parent->contact_address;
			} else {
				$customer = Customer::find($request->customer_id);
				$object->customer_id = $request->customer_id;
				$object->customer_type = $customer->customer_type;
				$object->customer_name = $customer->fullname;
				$object->customer_address = $customer->address;
				$object->customer_mobile = $customer->mobile;
				$object->gara_name = $customer->gara_name;
			}

            $object->status = $request->status;
            $object->department = Auth::user()->info->department->name;
            $object->employee_phone = Auth::user()->info->telephone;
            $object->employee_email = Auth::user()->info->email;
            $object->note = $request->note;
            $object->expire_date = $request->expire_date;
            $object->save();

            $object->generateCode();

            $productNeedExports = array_filter($request->products, function ($p) {
                return $p['need_export'];
            });

            if (!$object->validateProducts($productNeedExports)) {
                DB::rollBack();
                $json->success = false;
                $json->message = "Số lượng xuất không hợp lệ!";
                return Response::json($json);
            }

            $object->syncProducts($request->products);

            $json->success = true;
            if($object->status == 6) {
                $json->message = "Yêu cầu của bạn đã được gửi";
                $content = "Bạn có một yêu cầu xuất giữ cần duyệt: <b>".$object->code."</b>";
                $url = route("productPrepickRequest.show", $object->id, false);
                NotificationHelper::sendNotifyWithPermission('Trưởng phòng duyệt hàng giữ', $url, $content, true);

                // $notifications = [];
                // foreach(Warehouse::getAccountantIds($object->warehouse_id) as $user) {
                //     $notification = [
                //         'url' => route("productPrepickRequest.show", $object->id, false),
                //         'content' => Auth::user()->fullname." vừa tạo yêu cầu xuất giữ: <b>".$object->code."</b>",
                //         'status' => 0,
                //         'receiver_id' => $user,
                //         'created_by' => Auth::user()->id,
                //         'created_at' => Carbon::now(),
                //         'updated_at' => Carbon::now()
                //     ];
                //     array_push($notifications, $notification);
                // }
                // Notification::insert($notifications);

                // $message = [
                //     'url' => route("productPrepickRequest.show", $object->id, false),
                //     'content' => Auth::user()->fullname." vừa tạo yêu cầu xuất giữ: <b>".$object->code."</b>",
                //     'sender_name' => Auth::user()->fullname,
                //     'sender_avatar' => Auth::user()->avatar,
                //     'status' => 0,
                //     'created_at' => Carbon::now()
                // ];

                // Redis::publish("ke_toan_kho".$object->warehouse_id, json_encode($message));
            }

            if($object->status == 3) {
                $json->message = "Yêu cầu của bạn đã được lưu. Bạn cần gửi để yêu cầu được xử lý";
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
        $object = ProductPrepickRequest::findOrFail($id);
        if (!$object->canEdit()) {
            $json->success = false;
            $json->mesage = "Bạn không có quyền sửa yêu cầu này";
            return Response::json($json);
        };
        $rule = [
            // 'warehouse_id' => 'required|exists:warehouses,id',
            'status' => 'required|in:6,3',
            'products' => 'required|array|min:1',
            'products.*.qty' => 'required_if:need_export,1|numeric|max:999999',
            'expire_date' => 'required|date|after:today',
            'attachments.*' => 'required|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg|max:13048',
        ];

		if ($object->type == ThisModel::XUAT_GIU_KHAC) {
            $rule = array_merge($rule, [
				'note' => 'required|max:255',
            ]);
            if (!$object->attachments) {
                $rule = array_merge($rule, [
                    'attachments' => 'required|array|min:1',
                ]);
            }
        }

        $translate =
            [
                // 'warehouse_id.required' => 'Bắt buộc phải chọn',
                'products.required' => 'Bắt buộc phải chọn',
                'products.array' => 'Không hợp lệ',
                'products.min' => 'Bắt buộc phải chọn',
                'products.*.qty.numeric' => 'Không hợp lệ',
                'products.*.qty.min' => 'Phải lớn hơn 0',
                'products.*.qty.max' => 'Không được vượt quá 6 chữ số',
                'products.*.qty.required' => 'Bắt buộc nhập',
                'note.max' => 'Không được vượt quá 255 ký tự',
                'expire_date.required' => 'Bắt buộc phải nhập',
                'expire_date.date' => 'Không hợp lệ',
                'expire_date.after' => 'Phải nhập ngày tương lai',
                'attachments.*.required' => 'Bắt buộc phải chọn',
                'attachments.*.file' => 'Không hợp lệ',
                'attachments.*.max' => 'File không lớn hơn 13 MB',
                'attachments.*.mimes' => 'Chỉ nhận file .pdf, .png, .jpg, .docx, .doc, .xls, .xlsx, .jpeg',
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

        $config = Config::getConfig();
        $max_prepick = Carbon::now()->addDays($config->max_prepick_date);
        if ($request->expire_date > $max_prepick) {
            $json->success = false;
            $json->message = "Không thể giữ quá ".$max_prepick->format('d/m/Y');
            return Response::json($json);
        }

        $filter = array_filter($request->products, function ($p) {
            return $p['qty'] > 0;
        });
        if (count($filter) == 0) {
            $json->success = false;
            $json->message = 'SL đề nghị tất cả = 0. Không hợp lệ!';
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $object->status = $request->status;
            // $object->warehouse_id = $request->warehouse_id;
            $object->department = Auth::user()->info->department->name;
            $object->employee_phone = Auth::user()->info->telephone;
            $object->employee_email = Auth::user()->info->email;
            $object->note = $request->note;
            $object->expire_date = $request->expire_date;
            if ($object->type == ThisModel::XUAT_GIU_KHAC) {
                $customer = Customer::find($request->customer_id);
				$object->customer_id = $request->customer_id;
				$object->customer_type = $customer->customer_type;
				$object->customer_name = $customer->fullname;
				$object->customer_address = $customer->address;
				$object->customer_mobile = $customer->mobile;
				$object->gara_name = $customer->gara_name;
            }
            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'product_prepick_requests');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }
            $object->save();

            $productNeedExports = array_filter($request->products, function ($p) {
                return $p['need_export'];
            });
            if (!$object->validateProducts($productNeedExports)) {
                DB::rollBack();
                $json->success = false;
                $json->message = "Số lượng xuất không hợp lệ!";
                return Response::json($json);
            }

            $object->syncProducts($request->products);

            $json->success = true;
            if($object->status == 6) {
                $json->message = "Yêu cầu của bạn đã được gửi";
                $content = "Bạn có một yêu cầu xuất giữ cần duyệt: <b>".$object->code."</b>";
                $url = route("productPrepickRequest.show", $object->id, false);
                NotificationHelper::sendNotifyWithPermission('Trưởng phòng duyệt hàng giữ', $url, $content, true);
            }

            if($object->status == 3) {
                $json->message = "Yêu cầu của bạn đã được lưu. Bạn cần gửi để yêu cầu được xử lý";
            }

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function getDataForWarehousePrepickRequest(Request $request, $id) {
        $json = new stdClass();
        $object = ProductPrepickRequest::findOrFail($id);
        if (!$object->canApprove()) {
            $json->success = false;
            $json->message = "Không thể chọn phiếu này";
            return Response::json($json);
        }
        $json->success = true;
        $json->data = ProductPrepickRequest::getDataForWarehousePrepickRequest($id);

        return Response::json($json);
    }

    public function getApproveInfo($id) {
        $json = new stdClass();
        $json->success = true;
        $warehouse_prepick_request = WarehousePrepickRequest::where('product_prepick_request_id', $id)->first();
        if ($warehouse_prepick_request) {
            $json->data = WarehousePrepickRequestDetail::query()->from('warehouse_prepick_request_details as wprd')
                ->leftJoin('warehouse_prepick_requests as wpr', 'wpr.id', '=', 'wprd.parent_id')
                ->where('wpr.status', 1)
                ->where('wprd.parent_id', $warehouse_prepick_request->id)
                ->where('wprd.need_export', true)
                ->get();
        } else {
            $json->data = [];
        }
        return Response::json($json);
    }

    public function approve(Request $request, $id)
    {
        $json = new stdClass();
        $object = ProductPrepickRequest::findOrFail($id);
        if ($request->status == 6) {
            if (!$object->canManagerApprove()) {
                $json->success = false;
                $json->message = "Không có quyền";
                return Response::json($json);
            }
            if ($object->checkSwitchApprove()) {
                $object->status = 4;
                $object->manager_approver_id = auth()->user()->id;
                $object->manager_approved_time = Carbon::now();
                $object->save();
                if ($object->status == 4) {
                    $json->message = "Yêu cầu đã được chuyển đến BGĐ";
                    $content = "Bạn có một yêu cầu xuất giữ cần duyệt: <b>".$object->code."</b>";
                    $url = route("productPrepickRequest.show", $object->id, false);
                    NotificationHelper::sendNotifyWithPermission('Ban giám đốc duyệt hàng giữ', $url, $content);
                }
                $json->success = true;
                return Response::json($json);
            } else {
                $object->status = 2;
                $object->manager_approver_id = auth()->user()->id;
                $object->manager_approved_time = Carbon::now();
                $object->save();
                $json->message = "Thao tác thành công!";
                $content = "Bạn có một yêu cầu xuất giữ cần xử lý: <b>".$object->code."</b>";
                $url = route("productPrepickRequest.show", $object->id, false);
                NotificationHelper::sendNotifyWithPermission('Kế toán duyệt hàng giữ', $url, $content);
                $json->success = true;
                return Response::json($json);
            }

        }
        if ($request->status == 4) {
            if (!$object->canBoardOfManagerApprove()) {
                $json->success = false;
                $json->message = "Không có quyền";
                return Response::json($json);
            }

            $validate = FacadesValidator::make(
                $request->all(),
                [
                    'expire_date' => 'required|date|after:today'
                ],
                [
                    'expire_date.required' => 'Bắt buộc phải nhập',
                    'expire_date.date' => 'Không hợp lệ',
                    'expire_date.after' => 'Phải nhập ngày tương lai',
                ]
            );

            if ($validate->fails()) {
                $json->success = false;
                $json->errors = $validate->errors();
                $json->message = "Phải nhập ngày tương lai!";
                return Response::json($json);
            }
    
            $object->status = 2;
            $object->expire_date = $request->expire_date;
            $object->board_of_manager_approver_id = auth()->user()->id;
            $object->board_of_manager_approved_time = Carbon::now();
            $object->save();
            $json->message = "Thao tác thành công!";
            $content = "Bạn có một yêu cầu xuất giữ cần xử lý: <b>".$object->code."</b>";
            $url = route("productPrepickRequest.show", $object->id, false);
            NotificationHelper::sendNotifyWithPermission('Kế toán duyệt hàng giữ', $url, $content);
            $json->success = true;
            return Response::json($json);
        }
    }

    public function deny(Request $request, $id)
    {
        $json = new stdClass();
        $req = ProductPrepickRequest::findOrFail($id);
        if (!$req->canApprove() && !$req->canBoardOfManagerApprove() && !$req->canManagerApprove()) {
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

        $req->comment = $request->comment;
        $req->status = 3;
        $req->save();

        $notification = new Notification();
        $notification->url = route("productPrepickRequest.show", $req->id, false);
        $notification->content = Auth::user()->fullname.' vừa từ chối yêu cầu xuất giữ: <b>'.$req->code.'</b>';
        $notification->status = 0;
        $notification->receiver_id = $req->created_by;
        $notification->created_by = Auth::user()->id;

        $notification->save();

        Redis::publish("user_notification_".$req->created_by, messageFromNotification($notification));

        $json->success = true;
        $json->message = "Thao tác thành công!";
        return Response::json($json);
    }

    public function print($id) {
        $req = ProductPrepickRequest::where('id', $id)->firstOrFail();
        if (!$req->canView()) return view('not_found');
        $template = ReportTemplate::where('id', ReportTemplate::YEU_CAU_XUAT_GIU)->firstOrFail();
        $template = fillReport($template->template, $req->print_data);
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function printList(Request $request) {
        $data = ProductPrepickRequest::searchByFilter($request)->get();
        $result['CHI_TIET'] = ProductPrepickRequest::printListData($data);
        $result['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::DANH_SACH_YEU_CAU_XUAT_GIU)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function exportList(Request $request) {
        $data = ProductPrepickRequest::searchByFilter($request)->get();
        $result['CHI_TIET'] = ProductPrepickRequest::printListData($data);
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Danh sách yêu cầu xuất giữ';
        $result['COLSPAN'] = 9;
        $result['WIDTH'] = 1100;

        return (new ProductPrepickRequestExcel())
            ->forData($result)
            ->download('danh_sach_yeu_cau_xuat_giu.xlsx');
    }

    public function delete($id)
    {
        $object = ProductPrepickRequest::findOrFail($id);

        if ($object->canEdit()) {
            ProductPrepickRequestDetail::query()->where('parent_id', $object->id)->delete();
            $object->delete();
            $message = array(
                "message" => "Xóa phiếu thành công!",
                "alert-type" => "success"
            );
        } else {
            $message = array(
                "message" => "Không thể xóa!",
                "alert-type" => "warning"
            );
        }

        return redirect()->route('productPrepickRequest.index')->with($message);
    }

    public function deleteFile(Request $request, $id) {
        $json = new stdClass();
        $object = ProductPrepickRequest::findOrFail($id);
        if (!$object->canEdit()) {
            $json->success = false;
            $json->message = "Không có quyền";
            return Response::json($json);
        };
        $attachments = explode(", ", $object->attachments);
        if (!$request->file || !in_array($request->file, $attachments)) {
            $json->success = false;
            $json->message = "Không có file";
            return Response::json($json);
        }
        if (file_exists(public_path().$request->file)) unlink(public_path().$request->file);
        $attachments = array_diff($attachments, [$request->file]);
        $object->attachments = join(", ", $attachments);
        $object->save();
        $json->success = true;
        $json->message = "Xóa thành công";
        $json->data = $object;
        return Response::json($json);
    }

}
