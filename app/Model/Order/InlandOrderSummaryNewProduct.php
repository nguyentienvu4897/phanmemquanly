<?php

namespace App\Model\Order;
use Illuminate\Database\Eloquent\Model;

class InlandOrderSummaryNewProduct extends Model
{

    public function unit() {
        return $this->belongsTo( 'App\Model\Product\Unit', 'unit_id', 'id' );
    }

    public function model() {
        return $this->belongsTo( 'App\Model\Product\ProductModel', 'model_id', 'id' );
    }

    public function product() {
        return $this->belongsTo( 'App\Product', 'product_id', 'id' );
    }

    public function parent() {
        return $this->belongsTo('App\Model\Order\InlandOrderSummaryNew', 'parent_id', 'id');
    }

    public function details() {
        return $this->hasMany(InlandOrderSummaryNewCustomerDetail::class, 'parent_id', 'id');
    }

    public function old_details() {
        return $this->hasMany(InlandOrderSummaryNewProductDetail::class, 'parent_id', 'id'); // bảng này bỏ
    }

    // public function getCustomersAttribute() {
    //     $result = [];
    //     foreach($this->details as $c) {
    //         // foreach($d->customers as $c) {
    //             array_push($result, $c->customer_name ."(".($c->qty - $c->reduction).") - ".$c->order_request->employee_create->fullname." - ".$c->order_request->employee_create->info->department->code." - ".$c->order_request->code);
    //         // }
    //     }
    //     return $result;
    // }

    // public function getTotalQtyExceptMoveAttribute() {
    //     $sum = 0;
    //     foreach($this->details as $c) {
    //         // foreach($d->customers as $c) {
    //             if (!$c->can_be_move) $sum += $c->adjusted_qty;
    //         // }
    //     }
    //     $sum += $this->addition;
    //     return $sum;
    // }
}
