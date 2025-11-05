<?php

namespace App\Http\Controllers\Order;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use App\Product;
use App\Model\Product\Unit;
use App\Model\Product\Brand;
use App\Model\Product\Manufacture;
use App\Model\Product\Origin;
use App\Model\Product\Group;
use App\Model\Product\Category;
use App\Model\Common\Notification;
use App\Employee;
use App\Model\Sale\CustomerGroup;
use App\Model\Sale\Customer;
use App\Model\Common\Department;
use App\Model\Order\OrderNotification;
use Response;
use Validator;
use \stdClass;
use \Carbon\Carbon;
use DB;
use Illuminate\Support\Facades\Redis;
use App\Model\Product\Scope;
use App\Model\Product\Chapter;
use App\Model\Product\JobGroup;
use App\Model\Product\JobCluster;
use App\Model\Product\ProductModel;
use App\Model\Product\ProductGroupClassify;
use App\Model\Product\Barcode;
use App\Model\Order\OrderRequest;
use App\Model\Order\OrderRequestProduct;
use App\Model\Order\OrderRequestProductDetail;
use Yajra\DataTables\DataTables;

class OrderRequestsController extends Controller
{
    public function index(Request $request) {
        $brands = Brand::where('status', 1)->orderBy('name', 'asc')->get();
        $approvers = OrderRequest::leftJoin('employees', 'employees.id', '=', 'order_requests.approver_id')
            ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id', 'employee_infos.fullname as name'])
            ->distinct()
            ->get();
        return view('orders.order_requests.index', compact(['brands', 'approvers']));
    }

    public function forApprover(Request $request) {
        $brands = Brand::where('status', 1)->orderBy('name', 'asc')->get();
        $created_by = OrderRequest::leftJoin('employees', 'employees.id', '=', 'order_requests.created_by')
            ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id', 'employee_infos.fullname as name'])
            ->distinct()
            ->get();
        $departments = Department::select(['id', 'name'])->get();
        $notifications = OrderNotification::where('created_by', Auth::user()->id)
            ->with([
                'employee_create'=> withInfo(),
                'brand' => function($q) {
                    $q->select(['id', 'name']);
                }
            ])->get();
        return view('orders.order_requests.approver_index', compact(['brands', 'created_by', 'departments', 'notifications']));
    }

    public function forDepartmentApprover(Request $request) {
        $brands = Brand::where('status', 1)->orderBy('name', 'asc')->get();
        $created_by = OrderRequest::leftJoin('employees', 'employees.id', '=', 'order_requests.created_by')
            ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id', 'employee_infos.fullname as name'])
            ->distinct()
            ->get();
        $departments = Department::select(['id', 'name'])->get();
        $notifications = OrderNotification::where('created_by', Auth::user()->id)
            ->with([
                'employee_create'=> withInfo(),
                'brand' => function($q) {
                    $q->select(['id', 'name']);
                }
            ])->get();
        return view('orders.order_requests.department_approver_index', compact(['brands', 'created_by', 'departments', 'notifications']));
    }

    public function searchData(Request $request) {
        $orders = OrderRequest::searchByFilter($request);

        return Datatables::of($orders)
            ->editColumn('code', function ($order) {
                return '<a href="'.route('orderRequest.show', $order->id).'">'.$order->code.'</a>';
            })
            ->editColumn('created_at', function ($order) {
                return Carbon::parse($order->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($order) {
                return $order->employee_create->fullname;
            })
            ->editColumn('approver', function ($order) {
                return $order->approver->fullname;
            })
            ->editColumn('brand', function ($order) {
                return $order->brand->name;
            })
            ->editColumn('send_time', function ($order) {
                if (!$order->send_time) return '';
                return Carbon::parse($order->send_time)->format("d/m/Y H:i");
            })
            ->editColumn('department_approve_time', function ($order) {
                if (!$order->department_approve_time) return '';
                return Carbon::parse($order->department_approve_time)->format("d/m/Y H:i");
            })
            ->editColumn('approved_time', function ($order) {
                if (!$order->approved_time) return '';
                return Carbon::parse($order->approved_time)->format("d/m/Y H:i");
            })
            ->editColumn('notification', function ($order) {
                if (!$order->notification) return "";
                return $order->notification->employee_create->fullname." - ".$order->notification->brand->name." - ".Carbon::parse($order->notification->expired_date)->format("d/m/Y");
            })
            ->editColumn('status', function ($order) {
                if ($order->status == 1) {
                    return '<span class="bg-success status-span">Đã duyệt</span>';
                } else if ($order->status == 2) {
                    return '<span class="bg-danger status-span">Chờ duyệt</span>';
                } else if ($order->status == 3) {
                    return '<span class="bg-danger status-span">Đang tạo</span>';
                } else if ($order->status == 4) {
                    return '<span class="bg-success status-span">Đã tổng hợp</span>';
                } else if ($order->status == 5) {
                    return '<span class="bg-success status-span">Được duyệt mua</span>';
                } else if ($order->status == 6) {
                    return '<span class="bg-danger status-span">Chờ TP duyệt</span>';
                } else if ($order->status == 0) {
                    return '<span class="bg-danger status-span">Đã hủy</span>';
                }
            })
            ->addColumn('action', function ($order) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($order->status == 3 && Auth::user()->id == $order->created_by) {
                    $result = $result. ' <a href="'.route('orderRequest.edit', $order->id).'"  class="dropdown-item" title="Sửa yêu cầu"><i class="fa fa-angle-right"></i> Sửa yêu cầu</a>';
                    $result = $result. ' <a href="' . route('orderRequest.delete', $order->id) . '" title="Xóa yêu cầu" class="dropdown-item delete"><i class="fa fa-angle-right"></i> Xóa yêu cầu</a>';
                }
                $result = $result. '</div></div>';
                return $result;
            })
            ->addColumn('department', function ($order) {
                return $order->employee_create->info->department->name;
            })
            ->rawColumns(['code', 'status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    public function create(Request $request) {
        $units = Unit::where('status', 1)->orderBy('created_at', 'desc')->get();
        $notifications = OrderNotification::getDataForOrderRequest();
        $notification = null;
        $expired = false;
        if ($request->notification) {
            $notification = OrderNotification::where('id', $request->notification)->first();
            if ($notification) $expired = $notification->is_closed;
        }

        return view('orders.order_requests.create', compact(['units', 'notification', 'expired', 'notifications']));
    }

    public function edit(Request $request, $id) {
        $order = OrderRequest::findOrFail($id);
        if (!$order->canEdit()) return view('not_found');
        $order = OrderRequest::getDataForEdit($id);
        $units = Unit::where('status', 1)->orderBy('created_at', 'desc')->get();
        $notifications = OrderNotification::getDataForOrderRequest();
        $notification = null;
        $expired = false;
        $notification = OrderNotification::where('id', $order['notification_id'])
            ->with([
                'employee_create' => function($q) {
                    $q->select(['id', 'employee_info_id'])
                        ->with([
                            'info' => function($q1) {
                                $q1->select(['id', 'fullname']);
                            }
                        ]);
                },
                'brand' => function($q) {
                    $q->select(['id', 'name']);
                }
            ])
            ->first();

        return view('orders.order_requests.edit', compact(['units', 'order', 'notification',
            'expired', 'notifications']));
    }

    public function show(Request $request, $id) {
        $order = OrderRequest::findOrFail($id);
        if (!$order->canView()) return view('not_found');
        $object = OrderRequest::getDataForShow($id);
        $notifications = OrderNotification::where('expired_date', '>=', date('Y-m-d'))
            ->where('status', 2)
            ->where('brand_id', $order->brand_id)
            ->where('created_by', Auth::user()->id)
            ->with([
                'employee_create' => withInfo(),
                'brand' => function($q) {
                    $q->select(['id', 'name']);
                }
            ])
            ->get();
        return view('orders.order_requests.show', compact(['order', 'notifications', 'object']));
    }

    public function store(Request $request) {
        $rule = [
            'approver_id' => 'required|exists:employees,id',
            'department_approver_id' => 'required|exists:employees,id',
            'status' => 'required|numeric|in:6,3',
            'notification_id' => 'nullable|exists:order_notifications,id',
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
            $order = new OrderRequest();
            $order->department_approver_id = $request->department_approver_id;
            $order->approver_id = $request->approver_id;
            $order->notification_id = $request->notification_id;
            if ($request->notification_id) {
                $order_notification = OrderNotification::findOrFail($request->notification_id);
                if ($order_notification->is_closed) {
                    $json->success = false;
                    $json->message = "Luồng đặt hàng này đã đóng!";
                    return Response::json($json);
                }
                $order->brand_id = $order_notification->brand_id;
            } else $order->brand_id = $request->brand_id;
            $order->code = randomString(16);
            $order->status = $request->status;
            if ($order->status == 6) $order->send_time = Carbon::now();
            $order->note = $request->note;
            $order->save();

            $order->generateCode();

            foreach ($request->products as $p) {
                $product = Product::findOrFail($p['product_id']);
                if ($product->brand_id != $order->brand_id) {
                    $json->success = false;
                    $json->message = "Tạo yêu cầu thất bại!";
                    DB::rollBack();
                    return Response::json($json);
                }
            }

            $order->syncProducts($request->products);

            $json->success = true;
            if ($order->status == 6) {
                $notification = new Notification();
                $notification->url = route("orderRequest.show", $order->id, false);
                $notification->content = "Bạn có một yêu cầu đặt hàng cần duyệt từ ".Auth::user()->fullname;
                $notification->status = 0;
                $notification->receiver_id = $order->department_approver_id;
                $notification->created_by = Auth::user()->id;

                $notification->save();

                Redis::publish("user_notification_".$order->department_approver_id, messageFromNotification($notification));
                $json->message = "Yêu cầu của bạn đã được gửi";
            }

            if ($order->status == 3) {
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
        $order = OrderRequest::findOrFail($id);
        if (!$order->canEdit()) {
            $json->success = false;
            $json->message = "Bạn không có quyền";
            return Response::json($json);
        }
        $rule = [
            'approver_id' => 'required|exists:employees,id',
            'department_approver_id' => 'required|exists:employees,id',
            'notification_id' => 'nullable|exists:order_notifications,id',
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
            $order->status = $request->status;
            if ($request->notification_id) {
                $order_notification = OrderNotification::findOrFail($request->notification_id);
                if ($order_notification->is_closed) {
                    $json->success = false;
                    $json->message = "Luồng đặt hàng này đã đóng!";
                    return Response::json($json);
                }

                if ($order->brand_id != $order_notification->brand_id) {
                    $json->success = false;
                    $json->message = "Thương hiệu không khớp!";
                    return Response::json($json);
                }
                $order->notification_id = $request->notification_id;
            }
            $order->note = $request->note;
            $order->department_approver_id = $request->department_approver_id;
            $order->approver_id = $request->approver_id;
            if ($order->status == 6) $order->send_time = Carbon::now();
            $order->save();

            $order->syncProducts($request->products);

            $json->success = true;
            if ($order->status == 6) {
                $notification = new Notification();
                $notification->url = route("orderRequest.show", $order->id, false);
                $notification->content = "Bạn có một yêu cầu đặt hàng cần duyệt từ ".Auth::user()->fullname;
                $notification->status = 0;
                $notification->receiver_id = $order->department_approver_id;
                $notification->created_by = Auth::user()->id;

                $notification->save();

                Redis::publish("user_notification_".$order->department_approver_id, messageFromNotification($notification));
                $json->message = "Yêu cầu của bạn đã được gửi";
            }

            if ($order->status == 3) {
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
        $order = OrderRequest::findOrFail($id);
        if (!$order->canDepartmentApprove()) {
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
            if ($order->notification && $order->notification->is_closed) {
                if ($status == 2) {
                    $json->success = false;
                    $json->message = "Luồng đặt hàng này đã hết hạn!";
                    return Response::json($json);
                }
            }
            $order->department_approver_comment = $request->department_approver_comment;
            $order->status = $status;
            if ($status == 2) $order->department_approve_time = Carbon::now();
            $order->save();

            $json->success = true;
            $notification = new Notification();
            $notification->url = route("orderRequest.show", $order->id, false);
            if ($status == 2) $notification->content = "Trưởng phòng ".Auth::user()->fullname." đã duyệt yêu cầu đặt hàng <b>$order->code</b>";
            else $notification->content = "Trưởng phòng ".Auth::user()->fullname." không duyệt yêu cầu đặt hàng <b>$order->code</b>";
            $notification->status = 0;
            $notification->receiver_id = $order->created_by;
            $notification->created_by = Auth::user()->id;

            $notification->save();

            Redis::publish("user_notification_".$order->created_by, messageFromNotification($notification));

            if ($order->status == 2) {
                $approver_notification = new Notification();
                $approver_notification->url = route("orderRequest.show", $order->id, false);
                $approver_notification->content = "Bạn có một yêu cầu đặt hàng cần duyệt từ ".$order->employee_create->fullname;
                $approver_notification->status = 0;
                $approver_notification->receiver_id = $order->approver_id;
                $approver_notification->created_by = $order->created_by;

                $approver_notification->save();

                Redis::publish("user_notification_".$order->approver_id, messageFromNotification($approver_notification));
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
        $order = OrderRequest::findOrFail($id);
        if (!$order->canApprove()) {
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
                'notification_id' => 'required|exists:order_notifications,id'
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
            $notification = $order->notification;
            if ($request->status == 1 && !$notification) {
                $notification = OrderNotification::findOrFail($request->notification_id);
            }
            if ($request->status == 1 && $notification && $notification->is_closed) {
                $json->success = false;
                $json->message = "Luồng đặt hàng này đã hết hạn!";
                return Response::json($json);
            }
            $order->approver_comment = $request->approver_comment;
            $order->status = $request->status;
            if ($request->status == 1) {
                $order->approved_time = Carbon::now();
                if (!$order->notification_id) $order->notification_id = $request->notification_id;
            }
            $order->save();

            foreach($request->products as $p) {
                $request_product = OrderRequestProduct::where('parent_id', $order->id)
                    ->where('product_id', $p['product_id'])
                    ->where('unit_id', $p['unit_id'])
                    ->firstOrFail();
                $request_product->note = isset($p['note']) ? $p['note'] : null;
                $request_product->save();
            }

            $json->success = true;
            $notification = new Notification();
            $notification->url = route("orderRequest.show", $order->id, false);
            if ($order->status == 1) $notification->content = Auth::user()->fullname." đã duyệt yêu cầu đặt hàng <b>$order->code</b>";
            else if ($order->status == 3) $notification->content = Auth::user()->fullname." không duyệt yêu cầu đặt hàng <b>$order->code</b>";
            $notification->status = 0;
            $notification->receiver_id = $order->created_by;
            $notification->created_by = Auth::user()->id;

            $notification->save();

            Redis::publish("user_notification_".$order->created_by, messageFromNotification($notification));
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
        $order = OrderRequest::findOrFail($id);
        if (!$order->canApprove()) {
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

        $order->approver_comment = $request->approver_comment;
        $order->save();

        foreach($request->products as $p) {
            $request_product = OrderRequestProduct::where('parent_id', $order->id)
                ->where('product_id', $p['product_id'])
                ->where('unit_id', $p['unit_id'])
                ->firstOrFail();
            $request_product->note = isset($p['note']) ? $p['note'] : null;
            $request_product->save();
        }

        $json->success = true;
        $json->message = 'Thao tác thành công';
        return Response::json($json);
    }

    public function delete($id) {
        $order = OrderRequest::findOrFail($id);
        if (!$order->canDelete()) {
            $notificationMsg = array(
                "message" => "Không thể xóa yêu cầu!",
                "alert-type" => "warning"
            );
            return back()->with($notificationMsg);
        }

        $product_ids = OrderRequestProduct::where('parent_id', $order->id)->pluck('id')->toArray();
        OrderRequestProductDetail::whereIn('parent_id', $product_ids)->delete();
        OrderRequestProduct::where('parent_id', $order->id)->delete();
        $order->delete();

        $message = array(
            "message" => "Xóa yêu cầu thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('orderRequest.index')->with($message);
    }
}
