<?php

namespace App\Model\Order;
use Illuminate\Database\Eloquent\Model;

class DeliveryCostAskingRequestCustomer extends Model
{

    public function customer() {
        return $this->belongsTo( 'App\Model\Sale\Customer', 'customer_id', 'id' );
    }

	public function products() {
        return $this->hasMany('App\Model\Order\DeliveryCostAskingRequestCustomerProduct', 'parent_id', 'id');
    }

	public function syncProducts($list) {
        foreach ($list as $l) {
            $item = new DeliveryCostAskingRequestCustomerProduct();
            $item->product_id = $l['product_id'];
			$item->unit_id = $l['unit_id'];
            $item->qty = $l['qty'];
            $item->parent_id = $this->id;
			$item->delivery_cost_asking_request_id = $this->parent_id;
            $item->save();
        }
    }

	public function getRowspanAttribute() {
		return count($this->products);
	}
}
