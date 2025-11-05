<?php

namespace App\Http\Controllers\Order;

use App\Http\Controllers\Controller;
use App\Model\Order\InlandOrderNotification2;
use App\Model\Order\RootOrderRequest;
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
use App\Model\Order\InlandOrderNotification2 as ThisModel;
use App\Model\Order\InlandOrderRequest2;
use App\Model\Order\InlandOrderSummary2;
use Yajra\DataTables\DataTables;

class InlandOrderNotification2Controller extends Controller
{
    protected $view = 'orders.inland_order_notification2';

    public function index(Request $request) {
        return view($this->view.'.index', compact([]));
    }

    public function forCreator(Request $request) {
        return view($this->view.'.creator_index', compact([]));
    }

    public function searchData(Request $request) {
        $objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('brand', function ($object) {
                return $object->brand->name;
            })
            ->editColumn('manufacture', function ($object) {
                return $object->manufacture ? $object->manufacture->name : '';
            })
            ->editColumn('expired_date', function ($object) {
                $result = "<div>".Carbon::parse($object->expired_date)->format("d/m/Y")."</div>";
                if (!$object->is_closed && count($object->created_requests) > 0) {
                    $create = 0;
                    $send = 0;
                    $approve = 0;
                    foreach($object->created_requests as $req) {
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
            ->addColumn('request_count', function($object) {
                return $object->created_by == Auth::user()->id ? '<a href="'.route('inlandOrderNotification2.show', $object->id).'">'.count($object->requests).'</a>' : count($object->requests);
            })
            ->editColumn('status', function ($object) {
                if ($object->status == 1) {
                    return '<span class="bg-success status-span">Đã đóng</span>';
                } else if ($object->status == 2) {
                    if ($object->expired_date < date('Y-m-d')) {
                        if (count($object->requests) == 0) return '<span class="bg-danger status-span">Không có yêu cầu</span>';
                        return '<span class="bg-danger status-span">Đã hết hạn</span>';
                    }
                    return '<span class="bg-warning status-span">Đang tổng hợp</span>';
                }
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->canEdit()) {
                    $result = $result. ' <a href="'.route('inlandOrderNotification2.edit', $object->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa</a>';
                }
                if ($object->canResponse()) {
                    $result = $result. ' <a href="'.route('inlandOrderRequest2.create').'?notification='.$object->id.'" class="dropdown-item" title="Tạo yêu cầu"><i class="fa fa-angle-right"></i> Tạo yêu cầu</a>';
                }
                if ($object->canSummary()) {
                    $result = $result. ' <a href="'.route('inlandOrderNotification2.summary', $object->id).'" class="dropdown-item" title="Tổng hợp"><i class="fa fa-angle-right"></i> Tổng hợp</a>';
                }
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['status', 'expired_date', 'action', 'request_count'])
            ->addIndexColumn()
            ->make(true);
    }

    public function create(Request $request) {
        $order_request = null;
        if (!empty($request->order_request)) {
            $order_request = InlandOrderRequest2::find($request->order_request);
			$order_request->manufacture_id = $order_request->products[0]->manufacture_id;
        }
        return view($this->view.'.create', compact(['order_request']));
    }

    public function store(Request $request) {
        $validate = Validator::make(
			$request->all(),
			[
				'expired_date' => 'required|date|after_or_equal:tomorrow',
                'details' => 'required',
                'brand_id' => 'required|exists:brands,id',
                'manufacture_id' => 'required|exists:manufactures,id',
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
            $object = new ThisModel();
            $object->details = $request->details;
            $object->expired_date = $request->expired_date;
            $object->brand_id = $request->brand_id;
            $object->manufacture_id = $request->manufacture_id;
            $object->status = 2;
            $object->need_notification = $request->need_notification == "true";
            $object->save();

            if ($object->need_notification) {
                $users = Employee::where('status', '!=', 0)
                    ->where('id', '!=', Auth::user()->id)
                    ->select(['id'])
                    ->get();

                foreach($users as $user) {
                    Notification::create([
                        'url' => route("inlandOrderRequest2.create", ['notification' => $object->id], false),
                        'content' => "<b>".Auth::user()->fullname."</b> đang tổng hợp yêu cầu đặt hàng cho thương hiệu <b>".$object->brand->name."</b> – Xem ngay để đặt hàng bổ sung",
                        'status' => 0,
                        'details' => $request->details,
                        'expired_date' => $request->expired_date,
                        'receiver_id' => $user->id,
                        'created_by' => Auth::user()->id
                    ]);
                }

                $message = [
                    'url' => route("inlandOrderRequest2.create", ['notification' => $object->id], false),
                    'content' => "<b>".Auth::user()->fullname."</b> đang tổng hợp yêu cầu đặt hàng cho thương hiệu <b>".$object->brand->name."</b> – Xem ngay để đặt hàng bổ sung",
                    'sender_name' => Auth::user()->fullname,
                    'sender_avatar' => Auth::user()->avatar,
                    'status' => 0,
                    'created_at' => Carbon::now()
                ];

                Redis::publish("common", json_encode($message));
            }

            if ($request->order_request && $request->is_root_order_request != 1) {
                $order_request = InlandOrderRequest2::findOrFail($request->order_request);
                $order_request->inland_order_notification2_id = $object->id;
                $order_request->status = 1;
                $order_request->approver_id = Auth::user()->id;
                $order_request->approved_time = Carbon::now();
                $order_request->save();

                $notification = new Notification();
                $notification->url = route("inlandOrderRequest2.show", $order_request->id, false);
                $notification->content = Auth::user()->fullname." đã duyệt yêu cầu đặt hàng <b>$order_request->code</b>";
                $notification->status = 0;
                $notification->receiver_id = $order_request->created_by;
                $notification->created_by = Auth::user()->id;

                $notification->save();

                Redis::publish("user_notification_".$order_request->created_by, messageFromNotification($notification));
            }

            DB::commit();
            $json->data = $json->data = InlandOrderNotification2::query()->with(['brand', 'manufacture', 'employee_create.info'])->where('id', $object->id)->first();;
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
        $object = ThisModel::findOrFail($id);
        if ($object->created_by != Auth::user()->id) return view('not_found');
        return view($this->view.'.show', compact(['object']));
    }

    public function edit(Request $request, $id) {
        $object = ThisModel::where('id', $id)
            ->with([
                'requests' => function($q) {
                    $q->with([
                        'employee_create' => withInfo()
                    ]);
                },
                'employee_create' => withInfo(),
            ])
            ->firstOrFail();
        if (!$object->canEdit()) return view('not_found');
        return view($this->view.'.edit', compact(['object']));
    }

    public function update(Request $request, $id) {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) {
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
            $object->details = $request->details;
            $object->expired_date = $request->expired_date;
            $object->need_notification = $request->need_notification == "true";
            $object->save();

            if ($object->need_notification) {
                $users = Employee::where('status', '!=', 0)
                    ->where('id', '!=', Auth::user()->id)
                    ->select(['id'])
                    ->get();

                foreach($users as $user) {
                    Notification::create([
                        'url' => route("inlandOrderRequest2.create", ['notification' => $object->id], false),
                        'content' => "<b>".Auth::user()->fullname."</b> đã thay đổi nội dung tổng hợp yêu cầu đặt hàng cho thương hiệu <b>".$object->brand->name."</b> – Xem ngay để đặt hàng bổ sung",
                        'status' => 0,
                        'details' => $request->details,
                        'expired_date' => $request->expired_date,
                        'receiver_id' => $user->id,
                        'created_by' => Auth::user()->id
                    ]);
                }

                $message = [
                    'url' => route("inlandOrderRequest2.create", ['notification' => $object->id], false),
                    'content' => "<b>".Auth::user()->fullname."</b> đã thay đổi nội dung tổng hợp yêu cầu đặt hàng cho thương hiệu <b>".$object->brand->name."</b> – Xem ngay để đặt hàng bổ sung",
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
        $object = ThisModel::findOrFail($id);
        if (!$object->canSummary()) return view('not_found');
        $data = ThisModel::getDataForSummary($id);
        return view($this->view.'.summary', compact(['object', 'data']));
    }

    public function summaryStore(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        $json = new stdClass();
        if (!$object->canSummary()) {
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
            'products.*.details.*.inland_order_request2_id' => 'required|exists:inland_order_request2,id',
            'products.*.details.*.reduction' => 'required|min:0|max:9999',
            'products.*.details.*.customers' => 'required|array|min:1',
            'products.*.details.*.customers.*.detail_id' => 'required|exists:inland_order_request_product_detail2,id',
            'products.*.details.*.customers.*.reduction' => 'required|min:0|max:9999',
            'products.*.details.*.customers.*.reduction_note' => 'required_unless:products.*.details.*.customers.*.reduction,0',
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
            'products.*.details.*.customers.*.reduction_note.required_unless' => 'Ghi chú bắt buộc nhập'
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

        DB::beginTransaction();
        try {
            $summary = new InlandOrderSummary2();
            $summary->approver_id = $request->approver_id;
            $summary->brand_id = $object->brand_id;
            $summary->inland_order_notification2_id = $id;
            $summary->code = randomString(16);
            $summary->status = $request->status;
            $summary->note = $request->note;
            if ($summary->status == 5) $summary->first_received_time = Carbon::now();
            $summary->save();

            $summary->generateCode();

            $data = $summary->syncProducts($request->products);

            if (!$data['result']) {
                $json->success = false;
                $json->message = "Dữ liệu không hợp lệ!";
                return Response::json($json);
            }

            $object->status = 1;
            $object->save();

            $json->success = true;

            if ($summary->status == 5) {

                $reduced_requests = InlandOrderRequest2::whereIn('id', $data['reduced_requests'])->get();
                foreach($reduced_requests as $req) {
                    $notification = new Notification();
                    $notification->url = route("inlandOrderRequest2.show", $req->id, false);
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
                        'url' => route("inlandOrderSummary2.show", $summary->id, false),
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
                    'url' => route("inlandOrderSummary2.show", $summary->id, false),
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
