<?php

namespace App\Model\Order;
use Illuminate\Database\Eloquent\Model;

class OrderSummaryProduct extends Model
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

    public function details() {
        return $this->hasMany('App\Model\Order\OrderSummaryProductDetail', 'parent_id', 'id');
    }

    public function getCustomersAttribute() {
        $result = [];
        foreach($this->details as $d) {
            foreach($d->customers as $c) {
                array_push($result, $c->customer_name ."(".($c->qty - $c->reduction).") - ".$d->order_request->employee_create->fullname." - ".$d->order_request->employee_create->info->department->code." - ".$d->order_request->code);
            }
        }
        return $result;
    }
}
