<?php

namespace App\Model\Order;
use App\BaseModel;
use Auth;
use App\Product;
use App\Model\Warehouse\Warehouse;
use App\Model\Common\Notification;
use Illuminate\Support\Facades\Redis;
use App\Employee;
use \Carbon\Carbon;
use DB;
use App\Model\Common\Config;

class InlandProductArrivedNotify extends BaseModel
{

    public function products() {
        return $this->hasMany('App\Model\Order\InlandProductArrivedNotifyProduct', 'parent_id', 'id');
    }

    public function details() {
        return $this->hasMany('App\Model\Order\InlandProductArrivedNotifyProductDetail', 'inland_product_arrived_notify_id', 'id');
    }

    public function warehouse() {
        return $this->belongsTo('App\Model\Warehouse\Warehouse', 'warehouse_id', 'id');
    }

    public function contract() {
        return $this->belongsTo('App\Model\Order\InlandBuyContract2', 'inland_buy_contract2_id', 'id');
    }

    public function supplier() {
        return $this->belongsTo('App\Model\Sale\Supplier', 'supplier_id', 'id');
    }

    public static function getDataForShow($id) {
        $result = self::where('id', $id)
            ->with([
                'employee_create'=> withInfo(),
                'products' => function($q) {
                    $q->with([
                        'details' => function($q1) {
                            $q1->with([
                                'contract_detail' => function($q2) {
                                    $q2->with([
                                        'order_request' => function($q3) {
                                            $q3->select(['id', 'code', 'created_by'])
                                                ->with([
                                                    'employee_create' => withInfo(true)
                                                ]);
                                        },
                                    ]);
                                },
                            ])->where('qty', '>', 0);
                        }
                    ])->where('qty', '>', 0);
                },
                'warehouse' => function($q) {
                    $q->select(['id', 'code', 'name']);
                },
                'contract' => function($q) {
                    $q->select(['id', 'code']);
                },
            ])
            ->first();
        return $result;
    }

    public static function getDataForImport($id) {
        $object = self::where('id', $id)->first();
        $result = $object->toArray();

        $result['products'] = InlandProductArrivedNotifyProductDetail::from('inland_product_arrived_notify_product_details as ipanpd')
            ->join('inland_product_arrived_notify_products as ipanp', 'ipanp.id', '=', 'ipanpd.parent_id')
            ->where('inland_product_arrived_notify_id', $id)
            ->where('ipanpd.qty', '>', 0)
            ->select([
                'ipanpd.*', 'ipanpd.id as inland_notify_detail_id', 'ipanp.product_name',
                'ipanp.model_name', 'ipanp.code', 'ipanp.unit_name', 'ipanp.brand_name'
            ])->get();

        return $result;
    }

    public static function searchByFilter($request) {
        $result = self::with([
            'employee_create'=> withInfo(),
            'warehouse' => function($q) {
                $q->select(['id', 'name', 'code']);
            },
            'contract' => function($q) {
                $q->select(['id', 'code']);
            },
            'supplier' => function($q) {
                $q->select(['id', 'code', 'fullname']);
            },
        ]);

        if ($request->type == 'all') {

        } else if ($request->type == 'import') {
            $result = $result->where('status', 2)->where('created_by', Auth::user()->id);
        } else $result = $result->where('created_by', Auth::user()->id);

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%'.$request->code.'%');
        }

        if (!empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (!empty($request->supplier_id)) {
            $result = $result->where('supplier_id', $request->supplier_id);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->contract)) {
            $contracts = InlandBuyContract2::where('code', 'like', '%'.$request->contract.'%')->pluck('id')->toArray();
            $result = $result->whereIn('inland_buy_contract2_id', $contracts);
        }

        if (!empty($request->warehouse)) {
            $result = $result->where('warehouse_id', $request->warehouse);
        }

        if (!empty($request->startDate)) {
            $result = $result->where('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $result = $result->where('created_at', '<=', addDay($request->endDate));
        }

        if (!empty($request->productName)) {
            $ids = InlandProductArrivedNotifyProduct::where('product_name', 'like', '%'.$request->productName.'%')->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', array_unique($ids));
        }

        if (!empty($request->productCode)) {
            $ids = InlandProductArrivedNotifyProduct::where('code', 'like', '%'.$request->productCode.'%')->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', array_unique($ids));
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        return $result;
    }

    public function getRequestersAttribute() {
        $result = [];
        foreach($this->products as $p) {
            foreach($p->details as $d) {
                if ($d->contract_detail->type == 1) array_push($result, $d->contract_detail->summary_detail->detail->request->created_by);
            }
        }
        return array_unique($result);
    }

    public function generateCode() {
        $this->code = "PBHV-".generateCode(5, $this->id);
        $this->save();
    }

    public function canImport() {
        return $this->status == 2 && Auth::user()->id == $this->created_by;
    }

    public function send() {
        $notifications = [];
        foreach(Warehouse::getStockerIds($this->warehouse_id) as $user) {
            $notification = [
                'url' => route("inlandProductArrivedNotify.show", $this->id, false),
                'content' => Auth::user()->fullname." đã gửi phiếu báo hàng về <b>".$this->code."</b>",
                'status' => 0,
                'receiver_id' => $user,
                'created_by' => Auth::user()->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ];
            array_push($notifications, $notification);
        }
        Notification::insert($notifications);

        $message = [
            'url' => route("inlandProductArrivedNotify.show", $this->id, false),
            'content' => Auth::user()->fullname." đã gửi phiếu báo hàng về <b>".$this->code."</b>",
            'sender_name' => Auth::user()->fullname,
            'sender_avatar' => Auth::user()->avatar,
            'status' => 0,
            'created_at' => Carbon::now()
        ];

        Redis::publish("thu_kho".$this->warehouse_id, json_encode($message));

        foreach($this->requesters as $user) {
            $notification = new Notification();
            $notification->url = route("inlandProductArrivedNotify.show", $this->id, false);
            $notification->content = "Đã có hàng về cho yêu cầu đặt hàng của bạn";
            $notification->status = 0;
            $notification->receiver_id = $user;
            $notification->created_by = Auth::user()->id;

            $notification->save();

            Redis::publish("user_notification_".$user, messageFromNotification($notification));
        }
    }
}
