<?php

namespace App\Http\Controllers\Order;

use App\Http\Controllers\Controller;
use App\Http\Traits\ResponseTrait;
use App\Model\Order\OrderRequest;
use App\Model\Order\OrderRequest2;
use App\Model\Order\OrderSummary2;
use Illuminate\Http\Request;
use Auth;
use App\Product;
use App\Employee;
use App\Model\Sale\CustomerGroup;
use App\Model\Sale\Customer;
use App\Model\Common\Department;
use App\Model\Order\OrderNotification2;
use Response;
use Validator;
use \stdClass;
use DB;
use \Carbon\Carbon;
use App\Model\Common\Notification;
use Illuminate\Support\Facades\Redis;
use App\Model\Product\Barcode;
use App\Model\Order\OrderRequest2 as ThisModel;
use App\Model\Order\OrderRequestProduct2;
use App\Model\Order\OrderRequestProductDetail2;
use Yajra\DataTables\DataTables;

class OrderRequest2Controller extends Controller
{
    use ResponseTrait;

    protected $view = 'orders.order_request2';

    public function index(Request $request) {
        return view($this->view.'.index', compact([]));
    }

    public function all(Request $request) {
        return view($this->view.'.all', compact([]));
    }

    public function forApprover(Request $request) {
        $notifications = OrderNotification2::where('created_by', Auth::user()->id)
            ->with([
                'employee_create'=> withInfo(),
                'brand' => function($q) {
                    $q->select(['id', 'name']);
                },
                'manufacture' => function($q) {
                    $q->select(['id', 'name']);
                }
            ])->get();
        return view($this->view.'.approver_index', compact(['notifications']));
    }

    public function forDepartmentApprover(Request $request) {
        $notifications = OrderNotification2::where('created_by', Auth::user()->id)
            ->with([
                'employee_create'=> withInfo(),
                'brand' => function($q) {
                    $q->select(['id', 'name']);
                },
                'manufacture' => function($q) {
                    $q->select(['id', 'name']);
                }
            ])->get();
        return view($this->view.'.department_approver_index', compact(['notifications']));
    }

    public function searchData(Request $request) {
        $objects = ThisModel::searchByFilter($request);
        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<a href="'.route('orderRequest2.show', $object->id).'">'.$object->code.'</a>';
            })
            ->editColumn('root_order_request_code', function ($object) {
                return $object->root_order_request ? $object->root_order_request->code : null;
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('approver_id', function ($object) {
                return "<div class='product-name text-info'>".$object->approver->fullname."</div>
                <div class='product-attributes d-none'>
                    <div style='max-width: 300px'>
                        <div class='mb-2'><u><b>Mail:</b></u></div>".($object->approver->email ?? '').
                    "<div class='mt-2 mb-2'><u><b>Số điện thoại:</b></u></div>".($object->approver->info->telephone ?? '')
                    ."</div></div>";
            })
            ->editColumn('brand', function ($object) {
                return $object->brand->name;
            })
            ->editColumn('department_received_time', function ($object) {
                if (!$object->department_received_time) return '';
                return Carbon::parse($object->department_received_time)->format("d/m/Y H:i");
            })
            ->editColumn('department_approved_time', function ($object) {
                if (!$object->department_approved_time) return '';
                return Carbon::parse($object->department_approved_time)->format("d/m/Y H:i");
            })
            ->editColumn('approved_time', function ($object) {
                if (!$object->approved_time) return '';
                return Carbon::parse($object->approved_time)->format("d/m/Y H:i");
            })
            ->editColumn('received_time', function ($object) {
                if (!$object->received_time) return '';
                return Carbon::parse($object->received_time)->format("d/m/Y H:i");
            })
            ->editColumn('notification', function ($object) {
                if (!$object->notification) return "";
                return $object->notification->employee_create->fullname." - ".$object->notification->brand->name." - ".($object->notification->manufacture ? $object->notification->manufacture->name : '')." - ".Carbon::parse($object->notification->expired_date)->format("d/m/Y");
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, ThisModel::STATUSES);
            })
            ->editColumn('type', function ($object) {
                if ($object->type == ThisModel::NHAP_TON_KHO_DANG_VE) {
                    return 'Nhập tồn kho đang về';
                }
                return 'Đặt hàng thường';
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                $result = $result. ' <a href="'.route('orderRequest2.print', $object->id).'"  class="dropdown-item" title="In"><i class="fa fa-angle-right"></i> In</a>';
                if ($object->canEdit()) {
                    $result = $result. ' <a href="'.route('orderRequest2.edit', $object->id).'"  class="dropdown-item" title="Sửa yêu cầu"><i class="fa fa-angle-right"></i> Sửa</a>';
                    $result = $result. ' <a href="' . route('orderRequest2.delete', $object->id) . '" title="Xóa yêu cầu" class="dropdown-item delete"><i class="fa fa-angle-right"></i> Xóa</a>';
                }
                if ($object->created_by == Auth::user()->id) {
                    $result = $result. ' <a href="'.route('orderRequest2.copy', $object->id).'"  class="dropdown-item" title="Sao chép yêu cầu"><i class="fa fa-angle-right"></i> Sao chép</a>';
                }
                $result = $result. '</div></div>';
                return $result;
            })
            ->addColumn('department', function ($object) {
                return $object->employee_create->info->department->name;
            })
            ->rawColumns(['code', 'status', 'action', 'approver_id'])
            ->addIndexColumn()
            ->make(true);
    }

    public function create(Request $request) {
        $notifications = OrderNotification2::getDataForOrderRequest();
        $notification = null;
        $expired = false;
        if ($request->notification) {
            $notification = OrderNotification2::where('id', $request->notification)->first();
            if ($notification) $expired = $notification->is_closed;
        }

        return view($this->view.'.create', compact(['notification', 'expired', 'notifications']));
    }

    public function edit(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');
        $object = ThisModel::getDataForEdit($id);
        $notifications = OrderNotification2::getDataForOrderRequest();
        $notification = null;
        $expired = false;
        $notification = OrderNotification2::where('id', $object['order_notification2_id'])
            ->with([
                'employee_create' => withInfo(),
                'brand' => function($q) {
                    $q->select(['id', 'name']);
                }
            ])
            ->first();

        return view($this->view.'.edit', compact(['object', 'notification',
            'expired', 'notifications']));
    }

    public function copy(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        $object = ThisModel::getDataForEdit($id);
        $object['order_notification2_id'] = '';
        $notifications = OrderNotification2::getDataForOrderRequest();
        $notification = null;
        return view($this->view.'.copy', compact(['object', 'notification', 'notifications']));
    }

    public function show(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $data = ThisModel::getDataForShow($id);
        $notifications = OrderNotification2::where('expired_date', '>=', date('Y-m-d'))
            ->where('status', 2)
            ->where('brand_id', $object->brand_id)
            ->where('created_by', Auth::user()->id)
            ->with([
                'employee_create' => withInfo(),
                'brand' => function($q) {
                    $q->select(['id', 'name']);
                }
            ])
            ->get();
        return view($this->view.'.show', compact(['data', 'notifications', 'object']));
    }

    public function store(Request $request) {
        $rule = [
            'approver_id' => 'required|exists:employees,id',
            'department_approver_id' => 'required|exists:employees,id',
            'status' => 'required|numeric|in:6,3',
            'order_notification2_id' => 'nullable|exists:order_notification2,id',
            'brand_id' => 'required|exists:brands,id',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.unit_id' => 'required|exists:units,id',
            'products.*.details' => 'required|array|min:1',
            'products.*.details.*.customer_id' => 'required|exists:customers,id',
            'products.*.details.*.date_needed' => 'required|date|after:today',
            'products.*.details.*.qty' => 'required|numeric|min:1|max:999999999',
            'products.*.details.*.note' => 'required|max:255',
            'note' => 'nullable|max:255'
        ];

        $translate =
            [
                'approver_id.required' => 'Bắt buộc phải nhập',
                'department_approver_id.required' => 'Bắt buộc phải nhập',
                'brand_id.required' => 'Bắt buộc phải nhập',
                'products.required' => 'Bắt buộc phải nhập',
                'products.min' => 'Bắt buộc phải nhập',
                'products.*.product_id.required' => 'Bắt buộc phải nhập',
                'products.*.unit_id.required' => 'Bắt buộc phải nhập',
                'products.*.details.required' => 'Bắt buộc phải nhập',
                'products.*.details.min' => 'Bắt buộc phải nhập',
                'products.*.details.*.customer_id.required' => 'Bắt buộc phải nhập',
                'products.*.details.*.qty.required' => 'Bắt buộc phải nhập',
                'products.*.details.*.qty.numeric' => 'Không hợp lệ',
                'products.*.details.*.qty.min' => 'Không hợp lệ',
                'products.*.details.*.qty.max' => 'Không hợp lệ',
                'products.*.details.*.date_needed.required' => 'Bắt buộc phải nhập',
                'products.*.details.*.date_needed.date' => 'Không hợp lệ',
                'products.*.details.*.date_needed.after' => 'Không hợp lệ',
                'products.*.details.*.note.required' => 'Bắt buộc phải nhập',
                'note.max' => 'Không được nhập quá 255 ký tự'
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

        DB::beginTransaction();
        try {
            $object = new ThisModel();
            $object->department_approver_id = $request->department_approver_id;
            $object->approver_id = $request->approver_id;
            $object->order_notification2_id = $request->order_notification2_id;
            if ($request->order_notification2_id) {
                $order_notification = OrderNotification2::findOrFail($request->order_notification2_id);
                if ($order_notification->is_closed) {
                    $json->success = false;
                    $json->message = "Luồng đặt hàng này đã đóng!";
                    return Response::json($json);
                }
                $object->brand_id = $order_notification->brand_id;
            } else $object->brand_id = $request->brand_id;
            $object->code = randomString(16);
            $object->status = $request->status;
            if ($object->status == 6) $object->department_received_time = Carbon::now();
            $object->note = $request->note;
            $object->save();

            $object->generateCode();

            foreach ($request->products as $p) {
                $product = Product::findOrFail($p['product_id']);
                if ($product->brand_id != $object->brand_id) {
                    $json->success = false;
                    $json->message = "Hàng ".$product->name." có thương hiệu không khớp!";
                    DB::rollBack();
                    return Response::json($json);
                }
            }

            $object->syncProducts($request->products);

            $json->success = true;
            if ($object->status == 6) {
                $object->send();
                $json->message = "Yêu cầu của bạn đã được gửi";
            }

            if ($object->status == 3) {
                $json->message = "Yêu cầu lưu thành công! Yêu cầu cần được gửi để được xử lý";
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
            $json->message = "Bạn không có quyền";
            return Response::json($json);
        }
        $rule = [
            'approver_id' => 'required|exists:employees,id',
            'department_approver_id' => 'required|exists:employees,id',
            'order_notification2_id' => 'nullable|exists:order_notification2,id',
            'status' => 'required|numeric|in:6,3',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.unit_id' => 'required|exists:units,id',
            'products.*.details' => 'required|array|min:1',
            'products.*.details.*.customer_id' => 'required|exists:customers,id',
            'products.*.details.*.date_needed' => 'required|date|after:today',
            'products.*.details.*.qty' => 'required|numeric|min:1|max:999999999',
            'products.*.details.*.note' => 'required|max:255',
            'note' => 'nullable|max:255'
        ];

        $translate =
            [
                'approver_id.required' => 'Bắt buộc phải nhập',
                'department_approver_id.required' => 'Bắt buộc phải nhập',
                'products.required' => 'Bắt buộc phải nhập',
                'products.min' => 'Bắt buộc phải nhập',
                'products.*.product_id.required' => 'Bắt buộc phải nhập',
                'products.*.unit_id.required' => 'Bắt buộc phải nhập',
                'products.*.details.required' => 'Bắt buộc phải nhập',
                'products.*.details.min' => 'Bắt buộc phải nhập',
                'products.*.details.*.customer_id.required' => 'Bắt buộc phải nhập',
                'products.*.details.*.qty.required' => 'Bắt buộc phải nhập',
                'products.*.details.*.qty.numeric' => 'Không hợp lệ',
                'products.*.details.*.qty.min' => 'Không hợp lệ',
                'products.*.details.*.qty.max' => 'Không hợp lệ',
                'products.*.details.*.date_needed.required' => 'Bắt buộc phải nhập',
                'products.*.details.*.date_needed.date' => 'Không hợp lệ',
                'products.*.details.*.date_needed.after' => 'Không hợp lệ',
                'products.*.details.*.note.required' => 'Bắt buộc phải nhập',
                'note.max' => 'Không được nhập quá 255 ký tự'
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
            $json->message = "Sửa yêu cầu thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $object->status = $request->status;
            if ($request->order_notification2_id) {
                $order_notification = OrderNotification2::findOrFail($request->order_notification2_id);
                if ($order_notification->is_closed) {
                    $json->success = false;
                    $json->message = "Luồng đặt hàng này đã đóng!";
                    return Response::json($json);
                }

                if ($object->brand_id != $order_notification->brand_id) {
                    $json->success = false;
                    $json->message = "Thương hiệu không khớp!";
                    return Response::json($json);
                }
                $object->order_notification2_id = $request->order_notification2_id;
            }
            $object->note = $request->note;
            $object->department_approver_id = $request->department_approver_id;
            $object->approver_id = $request->approver_id;
            if ($object->status == 6) $object->department_received_time = Carbon::now();
            $object->save();

            foreach ($request->products as $p) {
                $product = Product::findOrFail($p['product_id']);
                if ($product->brand_id != $object->brand_id) {
                    $json->success = false;
                    $json->message = "Hàng ".$product->name." có thương hiệu không khớp!";
                    DB::rollBack();
                    return Response::json($json);
                }
            }

            $object->syncProducts($request->products);

            $json->success = true;
            if ($object->status == 6) {
                $object->send();
                $json->message = "Yêu cầu của bạn đã được gửi";
            }

            if ($object->status == 3) {
                $json->message = "Yêu cầu lưu thành công! Yêu cầu cần được gửi để được xử lý";
            }
            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function departmentApprove(Request $request, $id) {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canDepartmentApprove()) {
            $json->success = false;
            $json->message = "Bạn không có quyền";
            return Response::json($json);
        }
        $rule = [
            'status' => 'required|numeric|in:2,3',
        ];

        if ($request->status == 3) {
            $rule = array_merge($rule, [
                'department_approver_comment' => 'required'
            ]);
        }

        $translate =
            [
                'department_approver_comment.required' => 'Bắt buộc phải nhập',
                'department_approver_comment.max' => 'Không được nhập quá 255 ký tự',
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
            $status = $request->status;
            if ($object->notification && $object->notification->is_closed) {
                if ($status == 2) {
                    $json->success = false;
                    $json->message = "Luồng đặt hàng này đã hết hạn!";
                    return Response::json($json);
                }
            }
            $object->department_approver_comment = $request->department_approver_comment;
            $object->status = $status;
            if ($status == 2) {
                $object->department_approved_time = Carbon::now();
                $object->received_time = Carbon::now();
            }
            $object->save();

            $json->success = true;
            $notification = new Notification();
            $notification->url = route("orderRequest2.show", $object->id, false);
            if ($status == 2) $notification->content = "Trưởng phòng ".Auth::user()->fullname." đã duyệt yêu cầu đặt hàng nhập khẩu <b>$object->code</b>";
            else $notification->content = "Trưởng phòng ".Auth::user()->fullname." không duyệt yêu cầu đặt hàng nhập khẩu <b>$object->code</b>";
            $notification->status = 0;
            $notification->receiver_id = $object->created_by;
            $notification->created_by = Auth::user()->id;

            $notification->save();

            Redis::publish("user_notification_".$object->created_by, messageFromNotification($notification));

            if ($object->status == 2) {
                $approver_notification = new Notification();
                $approver_notification->url = route("orderRequest2.show", $object->id, false);
                $approver_notification->content = "Bạn có một yêu cầu đặt hàng nhập khẩu cần duyệt từ ".$object->employee_create->fullname;
                $approver_notification->status = 0;
                $approver_notification->receiver_id = $object->approver_id;
                $approver_notification->created_by = $object->created_by;

                $approver_notification->save();

                Redis::publish("user_notification_".$object->approver_id, messageFromNotification($approver_notification));
            }
            $json->message = "Thao tác thành công";
            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function approve(Request $request, $id) {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canApprove()) {
            $json->success = false;
            $json->message = "Bạn không có quyền";
            return Response::json($json);
        }
        $rule = [
            'status' => 'required|numeric|in:1,3',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required',
            'products.*.unit_id' => 'required',
        ];

        if ($request->status == 3) {
            $rule = array_merge($rule, [
                'approver_comment' => 'required'
            ]);
        } else {
            $rule = array_merge($rule, [
                'order_notification2_id' => 'required|exists:order_notification2,id'
            ]);
        }

        $translate =
            [
                'approver_comment.required' => 'Bắt buộc phải nhập',
                'approver_comment.max' => 'Không được nhập quá 255 ký tự',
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
            $notification = $object->notification;
            if ($request->status == 1 && !$notification) {
                $notification = OrderNotification2::findOrFail($request->order_notification2_id);
            }
            if ($request->status == 1 && $notification && $notification->is_closed) {
                $json->success = false;
                $json->message = "Luồng đặt hàng này đã hết hạn!";
                return Response::json($json);
            }
            $object->approver_comment = $request->approver_comment;
            $object->status = $request->status;
            if ($request->status == 1) {
                $object->approved_time = Carbon::now();
                if (!$object->order_notification2_id) $object->order_notification2_id = $request->order_notification2_id;
            }
            $object->save();

            foreach($request->products as $p) {
                $request_product = OrderRequestProduct2::where('parent_id', $object->id)
                    ->where('product_id', $p['product_id'])
                    ->where('unit_id', $p['unit_id'])
                    ->firstOrFail();
                $request_product->comment = isset($p['comment']) ? $p['comment'] : null;
                $request_product->save();
            }

            $json->success = true;
            $notification = new Notification();
            $notification->url = route("orderRequest2.show", $object->id, false);
            if ($object->status == 1) $notification->content = Auth::user()->fullname." đã duyệt yêu cầu đặt hàng nhập khẩu <b>$object->code</b>";
            else if ($object->status == 3) $notification->content = Auth::user()->fullname." không duyệt yêu cầu đặt hàng nhập khẩu <b>$object->code</b>";
            $notification->status = 0;
            $notification->receiver_id = $object->created_by;
            $notification->created_by = Auth::user()->id;

            $notification->save();

            Redis::publish("user_notification_".$object->created_by, messageFromNotification($notification));
            $json->message = "Thao tác thành công";
            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function updateApproverComment(Request $request, $id) {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canApprove()) {
            $json->success = false;
            $json->message = "Bạn không có quyền";
            return Response::json($json);
        }
        $rule = [
            'approver_comment' => 'required|max:255',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required',
            'products.*.unit_id' => 'required',
        ];

        $translate =
            [
                'approver_comment.required' => 'Bắt buộc phải nhập',
                'approver_comment.max' => 'Không được nhập quá 255 ký tự',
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

        $object->approver_comment = $request->approver_comment;
        $object->save();

        foreach($request->products as $p) {
            $request_product = OrderRequestProduct2::where('parent_id', $object->id)
                ->where('product_id', $p['product_id'])
                ->where('unit_id', $p['unit_id'])
                ->firstOrFail();
            $request_product->comment = isset($p['comment']) ? $p['comment'] : null;
            $request_product->save();
        }

        $json->success = true;
        $json->message = 'Thao tác thành công';
        return Response::json($json);
    }

    public function delete($id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canDelete()) {
            $notificationMsg = array(
                "message" => "Không thể xóa yêu cầu!",
                "alert-type" => "warning"
            );
            return back()->with($notificationMsg);
        }

        OrderRequestProductDetail2::where('order_request2_id', $object->id)->delete();
        OrderRequestProduct2::where('parent_id', $object->id)->delete();
        $object->delete();

        $message = array(
            "message" => "Xóa yêu cầu thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('orderRequest2.index')->with($message);
    }

    public function print(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $template = $object->print_template;
        return view('print', compact('template'));
    }

    public function cancelDetail($detail_id)
    {
        $order_detail = OrderRequestProductDetail2::query()->where('id', $detail_id)->firstOrFail();
        $order = $order_detail->request;
        if (!$order->canCancel()) {
            return $this->responseErrors('Không có quyền hủy yêu cầu');
        }
        $order_detail->can_cancel = 0;
        $order_detail->status = 0;
        $order_detail->save();
        return $this->responseSuccess('', 'Thao tác thành công');
    }

    public function cancel($id)
    {
        $object = OrderRequest2::query()->find($id);
        if (!$object->canCancel()) {
            return $this->responseErrors('Không có quyền hủy yêu cầu');
        }
        $object->status = OrderRequest2::DA_HUY;
        $object->can_cancel = 0;
        $object->save();
        return $this->responseSuccess($object, 'Thao tác thành công');
    }
}
