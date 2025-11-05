<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;
use App\Product;
use App\Model\Product\Unit;
use Auth;
use DB;
use \Carbon\Carbon;

class PrepickTransfer2Detail extends Model
{
	public function parent() {
        return $this->belongsTo(PrepickTransfer2::class, 'parent_id','id');
    }

    public function prepickDetail() {
        return $this->belongsTo('App\Model\Warehouse\PrepickDetail', 'from_prepick_detail_id','id');
    }

    public function product() {
        return $this->belongsTo('App\Product', 'product_id','id');
    }

    public function unit() {
        return $this->belongsTo('App\Model\Product\Unit', 'unit_id','id');
    }

    public function contractable () {
        return $this->morphTo();
    }

    public function updateWarehouse() {
        $prepick_detail = prepickDetail::find($this->from_prepick_detail_id);
        $prepick_log = new PrepickLog();
        $prepick_log->prepick_detail_id = $prepick_detail->id;
        $prepick_log->objectable_id = $this->parent->id;
        $prepick_log->objectable_type = get_class($this->parent()->getRelated());
        $prepick_log->qty_before = $prepick_detail->qty;
        $prepick_log->change = - $this->qty;

        $prepick_detail->qty -= $this->qty;
        $prepick_detail->save();

        $prepick_log->qty_after = $prepick_detail->qty;
        $prepick_log->save();

        $to_prepick_detail = PrepickDetail::where('product_id', $prepick_detail->product_id)
            ->where('employee_id', $this->parent->to_employee_id)
            ->where('customer_id', $this->parent->to_customer_id)
            ->where('expire_date', $this->parent->expire_date)
            ->where('company_id', Auth::user()->find($this->parent->created_by)->info->company_id)
            ->first();
        if (!$to_prepick_detail) {
            $to_prepick_detail = new PrepickDetail();
            $to_prepick_detail->product_id = $this->product_id;
            $to_prepick_detail->employee_id = $this->parent->to_employee_id;
            $to_prepick_detail->customer_id = $this->parent->to_customer_id;
            $to_prepick_detail->expire_date = $this->parent->expire_date;
            $to_prepick_detail->start_date = Carbon::now();
            $to_prepick_detail->company_id = Auth::user()->info->company_id;
            $to_prepick_detail->objectable_id = $this->parent->id;
            $to_prepick_detail->objectable_type = get_class($this->parent()->getRelated());

            $to_prepick_detail->qty = 0;
        }
        $to_prepick_log = new PrepickLog();
        $to_prepick_log->objectable_id = $this->id;
        $to_prepick_log->objectable_type = self::class;
        $to_prepick_log->qty_before = $to_prepick_detail->qty;
        $to_prepick_log->change = $this->qty;

        $to_prepick_detail->qty += $this->qty;
        $to_prepick_detail->save();

        $to_prepick_log->prepick_detail_id = $to_prepick_detail->id;
        $to_prepick_log->qty_after = $to_prepick_detail->qty;
        $to_prepick_log->save();
    }
}
