<?php

namespace App\Http\Controllers\Order;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use App\Product;
use App\Model\Product\Unit;
use App\Model\Product\Brand;
use App\Model\Common\Notification;
use App\Employee;
use Response;
use Validator;
use \stdClass;
use \Carbon\Carbon;
use DB;
use Illuminate\Support\Facades\Redis;
use App\Model\Order\OrderNotification;
use App\Model\Order\OrderRequest;
use Yajra\DataTables\DataTables;
use App\Model\Order\OrderSummary;
use App\Model\Order\OrderSummaryProduct;

class OrderNotificationsController extends Controller
{
    public function index(Request $request) {
        $created_by = Employee::getAll();
        $brand = Brand::where('status', '!=', 0)->select(['id', 'name'])->get();
        return view('orders.order_notifications.index', compact(['created_by', 'brand']));
    }

    public function forCreator(Request $request) {
        $created_by = Employee::getAll();
        $brand = Brand::where('status', '!=', 0)->select(['id', 'name'])->get();
        return view('orders.order_notifications.creator_index', compact(['created_by', 'brand']));
    }

    public function searchData(Request $request) {
        $orders = OrderNotification::searchByFilter($request);

        return Datatables::of($orders)
            ->editColumn('created_at', function ($order) {
                return Carbon::parse($order->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($order) {
                return $order->employee_create->fullname;
            })
            ->editColumn('brand', function ($order) {
                return $order->brand->name;
            })
            ->editColumn('expired_date', function ($order) {
                $result = "<div>".Carbon::parse($order->expired_date)->format("d/m/Y")."</div>";
                if (!$order->is_closed && count($order->created_requests) > 0) {
                    $create = 0;
                    $send = 0;
                    $approve = 0;
                    foreach($order->created_requests as $req) {
                        if ($req->status == 2 || $req->status == 6) $send++;
                        else if ($req->status == 3) $create++;
                        else if ($req->status == 1) $approve++;
                    }
                    if ($create > 0) $result = $result."<div class='text-info'><i>Bạn đã tạo ".$create." yêu cầu</i></div>";
                    if ($send > 0) $result = $result."<div class='text-warning'><i>Bạn đã gửi ".$send." yêu cầu</i></div>";
                    if ($approve > 0) $result = $result."<div class='text-success'><i>Bạn đã được duyệt ".$approve." yêu cầu</i></div>";
                }
                return $result;
            })
            ->addColumn('request_count', function($order) {
                return $order->created_by == Auth::user()->id ? '<a href="'.route('orderNotification.show', $order->id).'">'.count($order->requests).'</a>' : count($order->requests);
            })
            ->editColumn('status', function ($order) {
                if ($order->status == 1) {
                    return '<span class="bg-success status-span">Đã đóng</span>';
                } else if ($order->status == 2) {
                    if ($order->expired_date < date('Y-m-d')) {
                        if (count($order->requests) == 0) return '<span class="bg-danger status-span">Không có yêu cầu</span>';
                        return '<span class="bg-danger status-span">Đã hết hạn</span>';
                    }
                    return '<span class="bg-warning status-span">Đang tổng hợp</span>';
                }
            })
            ->addColumn('action', function ($order) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($order->canEdit()) {
                    $result = $result. ' <a href="'.route('orderNotification.edit', $order->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa</a>';
                }
                if ($order->canResponse()) {
                    $result = $result. ' <a href="'.route('orderRequest.create').'?notification='.$order->id.'" class="dropdown-item" title="Tạo yêu cầu"><i class="fa fa-angle-right"></i> Tạo yêu cầu</a>';
                }
                if ($order->canSummary()) {
                    $result = $result. ' <a href="'.route('orderNotification.summary', $order->id).'" class="dropdown-item" title="Tổng hợp"><i class="fa fa-angle-right"></i> Tổng hợp</a>';
                }
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['status', 'expired_date', 'action', 'request_count'])
            ->addIndexColumn()
            ->make(true);
    }

    public function create(Request $request) {
        $brands = Brand::where('status', 1)->select(['id', 'name'])->orderBy('name', 'ASC')->get();
        $order_request = null;
        if (!empty($request->order_request)) {
            $order_request = OrderRequest::find($request->order_request);
        }
        return view('orders.order_notifications.create', compact(['order_request', 'brands']));
    }

    public function store(Request $request) {
        $validate = Validator::make(
			$request->all(),
			[
				'expired_date' => 'required|date|after_or_equal:tomorrow',
                'details' => 'required',
                'brand_id' => 'required|exists:brands,id',
			],
			[
				'expired_date.required' => 'Bắt buộc phải nhập',
				'expired_date.date' => 'Không hợp lệ',
				'expired_date.after_or_equal' => 'Phải chọn ngày tương lai',
                'details.required' => 'Bắt buộc phải nhập',
                'brand_id.required' => 'Bắt buộc phải nhập'
			]
		);

		$json = new stdClass();

		if ($validate->fails()) {
			$json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo thông báo thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $order_notification = new OrderNotification();
            $order_notification->details = $request->details;
            $order_notification->expired_date = $request->expired_date;
            $order_notification->brand_id = $request->brand_id;
            $order_notification->status = 2;
            $order_notification->need_notification = $request->need_notification == "true";
            $order_notification->save();

            if ($order_notification->need_notification) {
                $users = Employee::where('status', '!=', 0)
                    ->where('id', '!=', Auth::user()->id)
                    ->select(['id'])
                    ->get();

                foreach($users as $user) {
                    Notification::create([
                        'url' => route("orderRequest.create", ['notification' => $order_notification->id], false),
                        'content' => "<b>".Auth::user()->fullname."</b> đang tổng hợp yêu cầu đặt hàng cho thương hiệu <b>".$order_notification->brand->name."</b> – Xem ngay để đặt hàng bổ sung",
                        'status' => 0,
                        'details' => $request->details,
                        'expired_date' => $request->expired_date,
                        'receiver_id' => $user->id,
                        'created_by' => Auth::user()->id
                    ]);
                }

                $message = [
                    'url' => route("orderRequest.create", ['notification' => $order_notification->id], false),
                    'content' => "<b>".Auth::user()->fullname."</b> đang tổng hợp yêu cầu đặt hàng cho thương hiệu <b>".$order_notification->brand->name."</b> – Xem ngay để đặt hàng bổ sung",
                    'sender_name' => Auth::user()->fullname,
                    'sender_avatar' => Auth::user()->avatar,
                    'status' => 0,
                    'created_at' => Carbon::now()
                ];

                Redis::publish("common", json_encode($message));
            }

            if ($request->order_request) {
                $order_request = OrderRequest::findOrFail($request->order_request);
                $order_request->notification_id = $order_notification->id;
                $order_request->status = 1;
                $order_request->approved_time = Carbon::now();
                $order_request->save();

                $notification = new Notification();
                $notification->url = route("orderRequest.show", $order_request->id, false);
                $notification->content = Auth::user()->fullname." đã duyệt yêu cầu đặt hàng <b>$order_request->code</b>";
                $notification->status = 0;
                $notification->receiver_id = $order_request->created_by;
                $notification->created_by = Auth::user()->id;

                $notification->save();

                Redis::publish("user_notification_".$order_request->created_by, messageFromNotification($notification));
            }

            DB::commit();
            $json->success = true;
            $json->message = "Tạo thông báo thành công";
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
            $json->success = false;
            $json->message = "Đã có lỗi xảy ra!";
            return Response::json($json);
        }
    }

    public function show($id) {
        $notification = OrderNotification::findOrFail($id);
        if ($notification->created_by != Auth::user()->id) return view('not_found');
        return view('orders.order_notifications.show', compact(['notification']));
    }

    public function edit(Request $request, $id) {
        $brands = Brand::where('status', 1)->select(['id', 'name'])->orderBy('name', 'ASC')->get();
        $notification = OrderNotification::where('id', $id)
            ->with([
                'requests' => function($q) {
                    $q->with([
                        'employee_create'=> function($q1) {
                            $q1->select(['id', 'employee_info_id'])
                                ->with([
                                    'info' => function($q2) {
                                        $q2->select(['id', 'fullname']);
                                    }
                                ]);
                        },
                    ]);
                },
                'employee_create'=> function($q1) {
                    $q1->select(['id', 'employee_info_id'])
                        ->with([
                            'info' => function($q2) {
                                $q2->select(['id', 'fullname']);
                            }
                        ]);
                },
            ])
            ->firstOrFail();
        if (!$notification->canEdit()) return view('not_found');
        return view('orders.order_notifications.edit', compact(['brands', 'notification']));
    }

    public function update(Request $request, $id) {
        $json = new stdClass();
        $order_notification = OrderNotification::findOrFail($id);
        if (!$order_notification->canEdit()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Không có quyền sửa thông báo này!";
            return Response::json($json);
        }
        $validate = Validator::make(
			$request->all(),
			[
				'expired_date' => 'required|date|after_or_equal:today',
                'details' => 'required',
			],
			[
				'expired_date.required' => 'Bắt buộc phải nhập',
				'expired_date.date' => 'Không hợp lệ',
				'expired_date.after_or_equal' => 'Không được chọn ngày quá khứ',
                'details.required' => 'Bắt buộc phải nhập',
			]
		);

		if ($validate->fails()) {
			$json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa thông báo thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $order_notification->details = $request->details;
            $order_notification->expired_date = $request->expired_date;
            $order_notification->need_notification = $request->need_notification == "true";
            $order_notification->save();

            if ($order_notification->need_notification) {
                $users = Employee::where('status', '!=', 0)
                    ->where('id', '!=', Auth::user()->id)
                    ->select(['id'])
                    ->get();

                foreach($users as $user) {
                    Notification::create([
                        'url' => route("orderRequest.create", ['notification' => $order_notification->id], false),
                        'content' => "<b>".Auth::user()->fullname."</b> đã thay đổi nội dung tổng hợp yêu cầu đặt hàng cho thương hiệu <b>".$order_notification->brand->name."</b> – Xem ngay để đặt hàng bổ sung",
                        'status' => 0,
                        'details' => $request->details,
                        'expired_date' => $request->expired_date,
                        'receiver_id' => $user->id,
                        'created_by' => Auth::user()->id
                    ]);
                }

                $message = [
                    'url' => route("orderRequest.create", ['notification' => $order_notification->id], false),
                    'content' => "<b>".Auth::user()->fullname."</b> đã thay đổi nội dung tổng hợp yêu cầu đặt hàng cho thương hiệu <b>".$order_notification->brand->name."</b> – Xem ngay để đặt hàng bổ sung",
                    'sender_name' => Auth::user()->fullname,
                    'sender_avatar' => Auth::user()->avatar,
                    'status' => 0,
                    'created_at' => Carbon::now()
                ];

                Redis::publish("common", json_encode($message));
            }

            DB::commit();
            $json->success = true;
            $json->message = "Sửa thông báo thành công";
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
            $json->success = false;
            $json->message = "Đã có lỗi xảy ra!";
            return Response::json($json);
        }
    }

    public function summary(Request $request, $id) {
        $order_notification = OrderNotification::findOrFail($id);
        if (!$order_notification->canSummary()) return view('not_found');
        $data = OrderNotification::getDataForSummary($id);
        return view('orders.order_notifications.summary', compact(['order_notification', 'data']));
    }

    public function summaryStore(Request $request, $id) {
        $order_notification = OrderNotification::findOrFail($id);
        $json = new stdClass();
        if (!$order_notification->canSummary()) {
            $json->success = false;
            $json->message = "Bạn không có quyền";
            return Response::json($json);
        }

        $rule = [
            'status' => 'required|in:3,5',
            'approver_id' => 'required|exists:employees,id',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.qty' => 'required|numeric|min:0|max:9999',
            'products.*.addition' => 'required|numeric|min:0|max:9999',
            'products.*.reduction' => 'required|numeric|min:0|max:9999',
            'products.*.total_qty' => 'required|numeric|min:0|max:9999',
            'products.*.details' => 'required|array|min:1',
            'products.*.note' => 'nullable|max:255',
            'products.*.details.*.request_id' => 'required|exists:order_requests,id',
            'products.*.details.*.reduction' => 'required|min:0|max:9999',
            'products.*.details.*.customers' => 'required|array|min:1',
            'products.*.details.*.customers.*.detail_id' => 'required|exists:order_request_product_details,id',
            'products.*.details.*.customers.*.reduction' => 'required|min:0|max:9999',
            'note' => 'nullable|max:255'
        ];

        $translate = [
            'approver_id.required' => 'Bắt buộc phải nhập',
            'products.*.qty.required' => 'Bắt buộc phải nhập',
            'products.*.qty.numeric' => 'Không hợp lệ',
            'products.*.qty.min' => 'Không hợp lệ',
            'products.*.qty.max' => 'Không hợp lệ',
            'products.*.addition.required' => 'Bắt buộc phải nhập',
            'products.*.addition.numeric' => 'Không hợp lệ',
            'products.*.addition.min' => 'Không hợp lệ',
            'products.*.addition.max' => 'Không hợp lệ',
            'products.*.reduction.required' => 'Bắt buộc phải nhập',
            'products.*.reduction.numeric' => 'Không hợp lệ',
            'products.*.reduction.min' => 'Không hợp lệ',
            'products.*.reduction.max' => 'Không hợp lệ',
            'products.*.total_qty.required' => 'Bắt buộc phải nhập',
            'products.*.total_qty.numeric' => 'Không hợp lệ',
            'products.*.total_qty.min' => 'Không hợp lệ',
            'products.*.total_qty.max' => 'Không hợp lệ',
        ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tổng hợp thất bại!";
            return Response::json($json);
        }

        foreach($request->products as $p) {
            $product = Product::find($p['product_id']);
            $unit = Unit::find($p['unit_id']);
            if (!$product->english_name || !$unit->english_name) {
                $json->success = false;
                $json->message = "Chưa đủ thông tin ngôn ngữ!";
                return Response::json($json);
            }
        }

        DB::beginTransaction();
        try {
            $summary = new OrderSummary();
            $summary->approver_id = $request->approver_id;
            $summary->brand_id = $order_notification->brand_id;
            $summary->order_notification_id = $id;
            $summary->code = randomString(16);
            $summary->status = $request->status;
            $summary->note = $request->note;
            if ($summary->status == 5) $summary->send_time = Carbon::now();
            $summary->save();

            $summary->generateCode();

            $data = $summary->syncProducts($request->products);

            if (!$data['result']) {
                DB::rollback();
                $json->success = false;
                $json->message = "Dữ liệu không hợp lệ!";
                return Response::json($json);
            }

            $order_notification->status = 1;
            $order_notification->save();

            $json->success = true;

            if ($summary->status == 5) {

                $reduced_requests = OrderRequest::whereIn('id', $data['reduced_requests'])->get();
                foreach($reduced_requests as $req) {
                    $notification = new Notification();
                    $notification->url = route("orderRequest.show", $req->id, false);
                    $notification->content = "Phiếu yêu cầu đặt hàng <b>".$req->code."</b> có điều chỉnh số lượng";
                    $notification->status = 0;
                    $notification->receiver_id = $req->created_by;
                    $notification->created_by = Auth::user()->id;

                    $notification->save();

                    Redis::publish("user_notification_".$req->created_by, messageFromNotification($notification));
                }

                $notifications = [];
                foreach(Employee::withPermission('Duyệt đơn hàng theo hãng') as $user) {
                    $notification = [
                        'url' => route("orderSummary.show", $summary->id, false),
                        'content' => Auth::user()->fullname." đã gửi phiếu tổng hợp đặt hàng <b>".$summary->code."</b>",
                        'status' => 0,
                        'receiver_id' => $user,
                        'created_by' => $summary->created_by,
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now()
                    ];
                    array_push($notifications, $notification);
                }
                Notification::insert($notifications);

                $message = [
                    'url' => route("orderSummary.show", $summary->id, false),
                    'content' => Auth::user()->fullname." đã gửi phiếu tổng hợp đặt hàng <b>".$summary->code."</b>",
                    'sender_name' => $summary->employee_create->fullname,
                    'sender_avatar' => $summary->employee_create->avatar,
                    'status' => 0,
                    'created_at' => Carbon::now()
                ];

                Redis::publish("don_hang_hang", json_encode($message));
                $json->message = "Phiếu tổng hợp đặt hàng của bạn đã được gửi";
            } else {
                $json->message = "Phiếu tổng hợp đặt hàng của bạn đã được lưu. Bạn cần gửi để phiếu được xử lý";
            }

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }
}
