<?php

namespace App\Model\Order;
use App\BaseModel;
use Illuminate\Database\Eloquent\Model;

class InlandOrderRequestProductDetail extends Model
{
    public function customer() {
        return $this->belongsTo('App\Model\Sale\Customer', 'customer_id', 'id' );
    }
}
