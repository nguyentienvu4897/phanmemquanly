<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use App\Product;
use App\Model\Product\Unit;
use Auth;
use DB;
use \Carbon\Carbon;
use Illuminate\Support\Facades\Redis;
use App\Model\Common\Notification;

class PrepickTransfer extends BaseModel
{
    public function warehouse() {
        return $this->belongsTo('App\Model\Warehouse\Warehouse', 'warehouse_id','id');
    }

    public function from_employee() {
        return $this->belongsTo('App\Employee', 'from_employee_id','id');
    }

    public function to_employee() {
        return $this->belongsTo('App\Employee', 'to_employee_id','id');
    }

    public function approver() {
        return $this->belongsTo('App\Employee', 'approver_id','id');
    }

    public function to_customer() {
        return $this->belongsTo('App\Model\Sale\Customer', 'to_customer_id','id');
    }

    public function from_customer() {
        return $this->belongsTo('App\Model\Sale\Customer', 'from_customer_id','id');
    }

    public function prepick_stock_detail() {
        return $this->belongsTo('App\Model\Warehouse\PrepickStockDetail', 'from_prepick_stock_detail_id','id');
    }

    public function product() {
        return $this->belongsTo('App\Product', 'product_id','id');
    }

    public function unit() {
        return $this->belongsTo('App\Model\Product\Unit', 'unit_id','id');
    }

    public static function getDataForShow($id) {
        return self::where('id', $id)
            ->with([
                'employee_create' => withInfo(),
                'from_employee' => withInfo(),
                'to_employee' => withInfo(),
                'product' => function($q) {
                    $q->select(['id', 'code', 'name']);
                },
                'unit' => function($q) {
                    $q->select(['id', 'name']);
                },
                'warehouse' => function($q) {
                    $q->select(['id', 'name']);
                },
                'from_customer' => function($q) {
                    $q->select(['id', 'fullname']);
                },
                'to_customer' => function($q) {
                    $q->select(['id', 'fullname']);
                },
            ])
            ->first();
    }

    public static function searchByFilter($request) {
        $result = self::with([
            'employee_create' => withInfo(),
            'from_employee' => withInfo(true),
            'to_employee' => withInfo(true),
            'approver' => withInfo(),
            'product' => function($q) {
                $q->select(['id', 'code', 'name']);
            },
            'unit' => function($q) {
                $q->select(['id', 'name']);
            },
            'warehouse' => function($q) {
                $q->select(['id', 'name']);
            },
            'from_customer' => function($q) {
                $q->select(['id', 'fullname']);
            },
            'to_customer' => function($q) {
                $q->select(['id', 'fullname']);
            },
        ]);

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->from_employee)) {
            $result = $result->where('from_employee_id', $request->from_employee);
        }

        if (!empty($request->to_employee)) {
            $result = $result->where('to_employee_id', $request->to_employee);
        }

        if (!empty($request->from_customer)) {
            $result = $result->where('from_customer_id', $request->from_customer);
        }

        if (!empty($request->to_customer)) {
            $result = $result->where('to_customer_id', $request->to_customer);
        }

        if (!empty($request->warehouse)) {
            $result = $result->where('warehouse_id', $request->warehouse);
        }

        if (!empty($request->approver)) {
            $result = $result->where('approver_id', $request->approver);
        }

        if (!empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (!empty($request->product_name)) {
            $product_ids = Product::where('name', 'like', '%'.$request->product_name.'%')->orWhere('code', 'like', '%'.$request->product_name.'%')->pluck('id')->toArray();
            $result = $result->whereIn('product_id', $product_ids);
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        return $result;
    }

    public function updateWarehouse() {
        $prepick_stock_detail = PrepickStockDetail::find($this->from_prepick_stock_detail_id);
        $prepick_log = new PrepickLog();
        $prepick_log->prepick_stock_detail_id = $prepick_stock_detail->id;
        $prepick_log->prepick_transfer_id = $this->id;
        $prepick_log->qty_before = $prepick_stock_detail->qty;
        $prepick_log->change = - $this->qty;

        $prepick_stock_detail->qty -= $this->qty;
        $prepick_stock_detail->save();

        $prepick_log->qty_after = $prepick_stock_detail->qty;
        $prepick_log->save();

        $to_prepick_stock_detail = PrepickStockDetail::where('stock_id', $prepick_stock_detail->stock_id)
            ->where('employee_id', $this->to_employee_id)
            ->where('customer_id', $this->to_customer_id)
            ->where('expire_date', $this->expire_date)
            ->first();
        if (!$to_prepick_stock_detail) {
            $to_prepick_stock_detail = new PrepickStockDetail();
            $to_prepick_stock_detail->employee_id = $this->to_employee_id;
            $to_prepick_stock_detail->stock_id = $prepick_stock_detail->stock_id;
            $to_prepick_stock_detail->customer_id = $this->to_customer_id;
            $to_prepick_stock_detail->expire_date = $this->expire_date;
            $to_prepick_stock_detail->qty = 0;
        }
        $to_prepick_log = new PrepickLog();
        $to_prepick_log->prepick_transfer_id = $this->id;
        $to_prepick_log->qty_before = $to_prepick_stock_detail->qty;
        $to_prepick_log->change = $this->qty;

        $to_prepick_stock_detail->qty += $this->qty;
        $to_prepick_stock_detail->save();

        $to_prepick_log->prepick_stock_detail_id = $to_prepick_stock_detail->id;
        $to_prepick_log->qty_after = $to_prepick_stock_detail->qty;
        $to_prepick_log->save();
    }

    public function canView() {
        return true;
    }

    public function canApprove() {
        return $this->status == 2 && Auth::user()->isWarehouseAccountant($this->warehouse_id);
    }

    public function send() {
        $notifications = [];
        foreach(Warehouse::getAccountantIds($this->warehouse_id) as $user) {
            $notification = [
                'url' => route("prepickTransfer.show", $this->id, false),
                'content' => Auth::user()->fullname." vừa tạo yêu cầu điều chuyển hàng giữ",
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
            'url' => route("prepickTransfer.show", $this->id, false),
            'content' => Auth::user()->fullname." vừa tạo yêu cầu điều chuyển hàng giữ",
            'sender_name' => Auth::user()->fullname,
            'sender_avatar' => Auth::user()->avatar,
            'status' => 0,
            'created_at' => Carbon::now()
        ];

        Redis::publish("ke_toan_kho".$this->warehouse_id, json_encode($message));
    }
}
