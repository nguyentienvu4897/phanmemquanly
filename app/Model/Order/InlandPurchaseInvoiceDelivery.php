<?php

namespace App\Model\Order;
use Illuminate\Database\Eloquent\Model;

class InlandPurchaseInvoiceDelivery extends Model
{

    public function condition() {
        return $this->belongsTo('App\Model\Order\ShippingCondition', 'condition_id', 'id');
    }

	public function start_port() {
        return $this->belongsTo('App\Model\Order\Port', 'start_port_id', 'id');
    }

	public function end_port() {
        return $this->belongsTo('App\Model\Order\Port', 'end_port_id', 'id');
    }
}
