<?php

namespace App\Model\Order;
use App\BaseModel;
use Auth;
use App\Product;
use DB;

class InlandOrderNotification2 extends BaseModel
{
    protected $table = 'inland_order_notification2';

    public function requests() {
        return $this->hasMany('App\Model\Order\InlandOrderRequest2', 'inland_order_notification2_id', 'id');
    }

    public function brand() {
        return $this->belongsTo('App\Model\Product\Brand', 'brand_id', 'id');
    }

    public function manufacture() {
        return $this->belongsTo('App\Model\Product\Manufacture', 'manufacture_id', 'id');
    }

    public static function getDataForSummary($id) {
        $notification = self::where('id', $id)
            ->with([
                'brand' => function($q) {
                    $q->select(['id', 'name']);
                },
                'manufacture' => function($q) {
                    $q->with([
                        'deputy' => withInfo()
                    ]);
                },
                'employee_create' => withInfo()
            ])
            ->firstOrFail();
        $requests = InlandOrderRequest2::where('inland_order_notification2_id', $id)->where('status', 1)->pluck('id')->toArray();
        $data = InlandOrderRequestProduct2::from('inland_order_request_product2 as p')
            ->whereIn('p.parent_id', $requests)
            ->with([
                'order_request' => function($q) {
                    $q->select(['id', 'code', 'created_by'])
                        ->with([
                            'employee_create' => withInfo(true)
                        ]);
                },
                'customers' => function ($q) {
                    $q->where('status', 1);
                },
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
            'manufacture' => $notification->manufacture,
            'data' => $data,
            'approver' => $notification->manufacture->deputy
        ];
    }

    public static function getDataForOrderRequest($brand_id = null, $manufacture_id = null) {
        $query = self::where('expired_date', '>=', date('Y-m-d'))
            ->where('status', 2)
            ->with([
                'employee_create' => withInfo(),
                'brand' => function($q) {
                    $q->select(['id', 'name']);
                },
                'manufacture' => function($q) {
                    $q->select(['id', 'name']);
                }
            ]);
        if ($brand_id) {
            $query->where('brand_id', $brand_id);
        }
        if ($manufacture_id) {
            $query->where('manufacture_id', $manufacture_id);
        }
        return $query->get();
    }

    public static function searchByFilter($request) {
        $result = self::with([
            'employee_create' => withInfo(),
            'brand' => function($query) {
                $query->select(['id', 'name']);
            },
            'manufacture' => function($query) {
                $query->select(['id', 'name']);
            },
            'requests' => function($q) {
                $q->select(['id', 'inland_order_notification2_id', 'status', 'created_by']);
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

        if (!empty($request->manufacture)) {
            $result = $result->where('manufacture_id', $request->manufacture);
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
