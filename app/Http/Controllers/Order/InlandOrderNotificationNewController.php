<?php

namespace App\Http\Controllers\Order;

use App\Http\Controllers\Controller;
use App\Model\Order\InlandOrderNotificationNew;
use App\Model\Order\RootOrderRequest;
use Illuminate\Http\Request;
use Auth;
use App\Product;
use App\Model\Product\Unit;
use App\Model\Product\Brand;
use App\Model\Common\Notification;
use App\Employee;
use App\Helpers\NotificationHelper;
use App\Http\Traits\ResponseTrait;
use Response;
use Validator;
use \stdClass;
use \Carbon\Carbon;
use DB;
use Illuminate\Support\Facades\Redis;
use App\Model\Order\InlandOrderNotificationNew as ThisModel;
use App\Model\Order\InlandOrderRequestNew;
use App\Model\Order\InlandOrderSummaryNew;
use App\Model\Order\OrderSummary2;
use App\Model\Order\OrderSummaryNotification2;
use App\Model\Order\RootOrderRequestProduct;
use App\Model\Order\RootOrderRequestProductDetail;
use Yajra\DataTables\DataTables;

class InlandOrderNotificationNewController extends Controller
{

    use ResponseTrait;

    protected $view = 'orders.inland_order_notification_new';

    public function index(Request $request) {
        $_type = $request->_type ?: 'index';
        $type = $request->type ?: '1';
        return view($this->view.'.index', compact(['_type', 'type']));
    }

    // public function forCreator(Request $request) {
    //     if (!auth()->user()->can('Tổng hợp đặt hàng trong nước')) {
    //         return view('not_found');
    //     }
    //     $_type = $request->_type ?: 'index';
    //     $type = $request->type ?: '1';
    //     return view($this->view.'.creator_index', compact(['_type', 'type']));
    // }

    public function searchData(Request $request) {
        $objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('notification', function ($object) {
                return $object->employee_create->fullname." - ".$object->brand->name." - ".($object->manufacture ? $object->manufacture->name : '')." - ".Carbon::parse($object->expired_date)->format("d/m/Y");
            })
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
                return '<a target="_blank" href="'.route('inlandOrderNotificationNew.show', $object->id).'">'.count($object->requests).'</a>';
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
                } else if ($object->status == 3) {
                    return '<span class="bg-danger status-span">Khóa</span>';
                }
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->canEdit()) {
                    $result = $result. ' <a href="'.route('inlandOrderNotificationNew.edit', $object->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa</a>';
                    $result = $result. ' <a href="'.route('inlandOrderNotificationNew.delete', $object->id).'" class="dropdown-item delete" title="Xóa"><i class="fa fa-angle-right"></i> Xóa</a>';
                }
                // if ($object->canResponse()) {
                //     $result = $result. ' <a href="'.route('inlandOrderRequestNew.create').'?notification='.$object->id.'" class="dropdown-item" title="Tạo yêu cầu"><i class="fa fa-angle-right"></i> Tạo yêu cầu</a>';
                // }
                if ($object->canSummary()) {
                    $result = $result. ' <a href="'.route('inlandOrderNotificationNew.summary', $object->id).'" class="dropdown-item" title="Tổng hợp"><i class="fa fa-angle-right"></i> Tổng hợp</a>';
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
            $order_request = InlandOrderRequestNew::find($request->order_request);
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
                'type' => 'required',
                'manufacture_id' => 'required|exists:manufactures,id',
			],
			[
				'expired_date.required' => 'Bắt buộc phải nhập',
				'expired_date.date' => 'Không hợp lệ',
				'expired_date.after_or_equal' => 'Phải chọn ngày tương lai',
                'details.required' => 'Bắt buộc phải nhập',
                'brand_id.required' => 'Bắt buộc phải nhập',
                'manufacture_id.required' => 'Bắt buộc phải nhập'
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
            $object->type = $request->type;
            $object->save();

            if ($object->need_notification) {
                $users = Employee::where('status', '!=', 0)
                    ->where('id', '!=', Auth::user()->id)
                    ->select(['id'])
                    ->get();

                foreach($users as $user) {
                    Notification::create([
                        'url' => route("inlandOrderNotificationNew.show", ['id' => $object->id], false),
                        'content' => "<b>".Auth::user()->fullname."</b> đang tổng hợp yêu cầu đặt hàng cho thương hiệu <b>".$object->brand->name."</b> – Xem ngay để đặt hàng bổ sung",
                        'status' => 0,
                        'details' => $request->details,
                        'expired_date' => $request->expired_date,
                        'receiver_id' => $user->id,
                        'created_by' => Auth::user()->id
                    ]);
                }

                $message = [
                    'url' => route("inlandOrderNotificationNew.show", ['id' => $object->id], false),
                    'content' => "<b>".Auth::user()->fullname."</b> đang tổng hợp yêu cầu đặt hàng cho thương hiệu <b>".$object->brand->name."</b> – Xem ngay để đặt hàng bổ sung",
                    'sender_name' => Auth::user()->fullname,
                    'sender_avatar' => Auth::user()->avatar,
                    'status' => 0,
                    'created_at' => Carbon::now()
                ];

                Redis::publish("common", json_encode($message));
            }

            if ($request->order_request && $request->is_root_order_request != 1) {
                $order_request = InlandOrderRequestNew::findOrFail($request->order_request);
                $order_request->inland_order_notification_new_id = $object->id;
                $order_request->status = 1;
                $order_request->approver_id = Auth::user()->id;
                $order_request->approved_time = Carbon::now();
                $order_request->save();

                $notification = new Notification();
                $notification->url = route("inlandOrderRequestNew.show", $order_request->id, false);
                $notification->content = Auth::user()->fullname." đã duyệt yêu cầu đặt hàng <b>$order_request->code</b>";
                $notification->status = 0;
                $notification->receiver_id = $order_request->created_by;
                $notification->created_by = Auth::user()->id;

                $notification->save();

                Redis::publish("user_notification_".$order_request->created_by, messageFromNotification($notification));
            }

            DB::commit();
            $json->data = InlandOrderNotificationNew::query()->with(['brand', 'manufacture', 'employee_create.info'])->where('id', $object->id)->first();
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
        // if ($object->created_by != Auth::user()->id) return view('not_found');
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
            if (!empty($request->change_created_by)) {
                $object->created_by = $request->change_created_by;
            }
            $object->save();

            if ($object->need_notification) {
                $users = Employee::where('status', '!=', 0)
                    ->where('id', '!=', Auth::user()->id)
                    ->select(['id'])
                    ->get();

                foreach($users as $user) {
                    Notification::create([
                        'url' => route("inlandOrderNotificationNew.show", ['id' => $object->id], false),
                        'content' => "<b>".Auth::user()->fullname."</b> đã thay đổi nội dung tổng hợp yêu cầu đặt hàng cho thương hiệu <b>".$object->brand->name."</b> – Xem ngay để đặt hàng bổ sung",
                        'status' => 0,
                        'details' => $request->details,
                        'expired_date' => $request->expired_date,
                        'receiver_id' => $user->id,
                        'created_by' => Auth::user()->id
                    ]);
                }

                $message = [
                    'url' => route("inlandOrderNotificationNew.show", ['id' => $object->id], false),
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
            return $this->responseErrors('Bạn không có quyền');
        }

        $rule = [
            'status' => 'required|in:3,2,5',
            'type' => 'required|in:1,2',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.qty' => 'required|numeric|min:0|max:99999999',
            'products.*.adjusted_qty' => 'required|numeric|min:0|max:99999999',
            'products.*.addition' => 'required|numeric|min:0|max:99999999',
            'products.*.total_qty' => 'required|numeric|min:0|max:99999999',
            'products.*.details' => 'nullable|array|min:1',
            'products.*.details.*.inland_order_request_new_id' => 'required|exists:inland_order_request_news,id',
            'products.*.details.*.detail_id' => 'required_if:products.*.details.*.type,1',
            'products.*.details.*.adjusted_qty' => 'required|min:0|max:99999999',
            'products.*.details.*.qty' => 'required|min:0|max:99999999',
            'products.*.details.*.type' => 'required|in:1,2',
            'note' => 'nullable|max:255'
        ];

        foreach ($request->products as $key_p => $product) {
            if (isset($product['details'])) {
                foreach($product['details'] as $key_d => $customer) {
                    if ($customer['adjusted_qty'] != $customer['qty'] && $request->status != 2 && $customer['type'] == 1) {
                        $rule['products.'.$key_p.'.details.'.$key_d.'.note'] = 'required';
                    }
                }
            }

        }

        $validate = Validator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Tổng hợp thất bại!', $validate->errors());
        }

        if ($request->skip_check != '1') {
            $approved = InlandOrderRequestNew::where('inland_order_notification_new_id', $object->id)
                ->where('status', 1)
                ->pluck('id')
                ->toArray();
            foreach ($request->products as $p) {
                foreach ($p['details'] as $d) {
                    if (in_array($d['inland_order_request_new_id'], $approved)) $approved = array_diff($approved, [$d['inland_order_request_new_id']] );
                }
            }
            if (count($approved)) {
                $json->success = false;
                $json->need_check = true;
                $json->message = "Có phiếu yêu cầu chưa tổng hợp!";
                return Response::json($json);
            }
        }

        DB::beginTransaction();
        try {
            $summary = new InlandOrderSummaryNew();
            $summary->brand_id = $object->brand_id;
            $summary->manufacture_id = $object->manufacture_id;
            $summary->inland_order_notification_new_id = $id;
            $summary->code = randomString(16);
            $summary->status = $request->status;
            $summary->note = $request->note;
            $summary->type = $request->type;
            $summary->rule_contract_id = $request->rule_contract_id;
            $summary->rule_contract_code = $request->rule_contract_code;
            $summary->supplier_id = $request->supplier_id;
            $summary->delivery_address = $request->delivery_address;

            if ($summary->status == 5) $summary->received_time = Carbon::now();
            $summary->save();

            $summary->generateCode();
            $summary->syncOrderNotifications($request->order_notifications);

            $data = $summary->syncProducts($request->products);

            if (!$data['result']) {
                return $this->responseErrors('Dữ liệu không hợp lệ!');
            }

            $json->success = true;

            if ($summary->status == 5) {
                $summary->received_time = Carbon::now();
                $summary->save();
                $reduced_requests = InlandOrderRequestNew::whereIn('id', $data['reduced_requests'])->get();
                foreach($reduced_requests as $req) {
                    $url = route("inlandOrderRequestNew.show", $req->id, false);
                    $content = "Phiếu yêu cầu đặt hàng <b>".$req->code."</b> có điều chỉnh số lượng";
                    NotificationHelper::sendNotify($req->created_by, $url, $content);
                }
                $url = route("inlandOrderSummaryNew.show", $summary->id, false);
                $content = "Bạn có đơn hỏi hàng - PO cần duyệt từ <b>".auth()->user()->fullname."</b>";
                NotificationHelper::sendNotifyWithPermission('Duyệt đơn hỏi hàng - PO trong nước', $url, $content);
                // NotificationHelper::sendNotify($summary->created_by,  $url, $content);

                $message = "Phiếu tổng hợp đặt hàng của bạn đã được gửi";
            } else if ($summary->status == 2) {
                $summary->approver_id = Auth::user()->id;
                $summary->approved_time = Carbon::now();
                $summary->received_time = Carbon::now();
                $summary->save();
                // cập nhật ngày tổng hợp đơn về yêu cầu nhập hàng
                foreach ($summary->customers as $customer) {
                    $order_request_detail = $customer->detail;
                    if ($order_request_detail) {
                        $root_order_request_detail = $order_request_detail->root_detail;
                        $root_order_request_detail->summary_date = Carbon::now();
                        $root_order_request_detail->status = RootOrderRequestProductDetail::DAM_PHAN_DON_HANG;
                        $root_order_request_detail->save();
                    }

                }
                $message = "Thao tác thành công";
            } else {
                $message = "Phiếu tổng hợp đặt hàng của bạn đã được lưu. Bạn cần gửi để phiếu được xử lý";
            }

            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function getDataForSummary(Request $request)
    {
        $data = ThisModel::getDataForSummary($request->id);

        return $this->responseSuccess($data);
    }

    /**
     * @return \Illuminate\Http\RedirectResponse
     */
    public function delete($id)
    {
        $object = ThisModel::query()->findOrFail($id);
        if ($object->canEdit()) {
            if (count($object->requests) > 0) {
                $object->status = 3;
                $object->save();
            } else {
                $object->delete();
            }
        }

        return redirect()->back()->with([
            'message' => 'Xóa phiếu thành công!',
            "alert-type" => "success"
        ]);
    }
}
