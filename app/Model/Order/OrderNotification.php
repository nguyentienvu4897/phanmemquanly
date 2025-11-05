<?php

namespace App\Model\Order;
use App\BaseModel;
use Auth;
use App\Product;
use DB;

class OrderNotification extends BaseModel
{
    public function requests() {
        return $this->hasMany('App\Model\Order\OrderRequest', 'notification_id', 'id');
    }

    public function brand() {
        return $this->belongsTo('App\Model\Product\Brand', 'brand_id', 'id');
    }

    public static function getDataForSummary($id) {
        $notification = self::where('id', $id)
            ->with([
                'requests' => function($q) {
                    $q->where('status', 1)
                        ->select(['id', 'code', 'notification_id']);
                }
            ])
            ->firstOrFail();
        $requests = OrderRequest::where('notification_id', $id)->where('status', 1)->pluck('id')->toArray();
        $data = OrderRequestProduct::from('order_request_products as p')
            ->whereIn('p.parent_id', $requests)
            ->with([
                'order_request' => function($q) {
                    $q->select(['id', 'code', 'created_by'])
                        ->with([
                            'employee_create' => withInfo(true)
                        ]);
                },
                'customers',
                'product' => function($q) {
                    $q->select(['id', 'english_name']);
                },
                'unit' => function($q) {
                    $q->select(['id', 'english_name']);
                },
            ])
            ->get();
        return [
            'notification' => $notification,
            'brand' => $notification->brand,
            'data' => $data
        ];
    }

    public static function getDataForOrderRequest() {
        return OrderNotification::where('expired_date', '>=', date('Y-m-d'))
            ->where('status', 2)
            ->with([
                'employee_create' => withInfo(),
                'brand' => function($q) {
                    $q->select(['id', 'name']);
                }
            ])
            ->get();
    }

    public static function searchByFilter($request) {
        $result = OrderNotification::select([
            'id',
            'created_at',
            'created_by',
            'expired_date',
            'brand_id',
            'status'
        ])->with([
            'employee_create'=> function($query) {
                $query->select(['id', 'employee_info_id'])
                    ->with([
                        'info' => function($q) {
                            $q->select(['id', 'fullname']);
                        }
                    ]);
            },
            'brand'=> function($query) {
                $query->select(['id', 'name']);
            },
            'requests' => function($q) {
                $q->select(['id', 'notification_id', 'status', 'created_by']);
            }
        ]);

        if ($request->type == 'employee') {

        } else if (Auth::user()->can('Tổng hợp đặt hàng')) {
            $result = $result->where('created_by', Auth::user()->id);
        }

        if (!empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->brand)) {
            $result = $result->where('brand_id', $request->brand);
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        return $result;
    }

    public function getCreatedRequestsAttribute() {
        $result = [];
        foreach($this->requests as $req) {
            if ($req->created_by == Auth::user()->id) {
                array_push($result, $req);
            }
        }
        return $result;
    }

    public function getApprovedRequestsAttribute() {
        $result = [];
        foreach($this->requests as $req) {
            if ($req->status == 1) {
                array_push($result, $req);
            }
        }
        return $result;
    }

    public function getIsClosedAttribute() {
        return $this->status != 2 || $this->expired_date < date('Y-m-d');
    }

    public function canEdit() {
        return $this->status == 2 && $this->created_by == Auth::user()->id;
    }

    public function canResponse() {
        return $this->status == 2 && $this->created_by != Auth::user()->id && $this->expired_date >= date('Y-m-d');
    }

    public function canSummary() {
        if (count($this->approved_requests) == 0) return false;
        return $this->status == 2 && $this->created_by == Auth::user()->id;
    }
}
