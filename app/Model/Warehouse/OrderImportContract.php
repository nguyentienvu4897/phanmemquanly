<?php

namespace App\Model\Warehouse;
use Illuminate\Database\Eloquent\Model;

class OrderImportContract extends Model
{

    public function contract() {
        return $this->belongsTo( 'App\Model\Order\BuyContract2', 'buy_contract2_id', 'id' );
    }

    public function costs() {
        return $this->hasMany('App\Model\Warehouse\OrderImportContractCost', 'parent_id', 'id');
    }

    public function order_import_request() {
        return $this->belongsTo( 'App\Model\Warehouse\OrderImportRequest', 'order_import_request_id', 'id' );
    }

    public function getDetailsAttribute() {
        return OrderImportRequestProductDetail::where('order_import_request_id', $this->order_import_request_id)->where('buy_contract2_id', $this->buy_contract2_id)->get();
    }

    public function getTotalPriceAttribute() {
        $sum = 0;
        foreach ($this->details as $d) {
            $sum += $d->total_exchanged_price;
        }
        return $sum;
    }

    public function getTotalCostAttribute() {
        $sum = 0;
        foreach ($this->costs as $c) {
            $sum += $c->value * $this->order_import_request->exchange_rate;
        }
        return $sum;
    }

    public function getEachSupplierAllocationAttribute() {
        return $this->total_cost / $this->total_price;
    }
}
