<?php

namespace App\Model\Common;

use App\Model\Order\Port;
use App\Model\Order\ShippingCondition;
use Illuminate\Database\Eloquent\Model;

class PickUpAddress extends Model
{

    public function condition() {
        return $this->belongsTo(ShippingCondition::class, 'condition_id', 'id');
    }

    public function start_port() {
        return $this->belongsTo(Port::class, 'start_port_id', 'id');
    }

    public static function getData() {
        return PickUpAddress::query()
        ->with(['start_port', 'condition'])
        ->get();
    }
}
