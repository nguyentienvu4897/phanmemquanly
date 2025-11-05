<?php

namespace App\Model\Order;
use Illuminate\Database\Eloquent\Model;

class InlandProductArrivedNotifyProductDetail extends Model
{

    public function contract_detail() {
        return $this->belongsTo( 'App\Model\Order\InlandBuyContractProductDetail2', 'contract_detail_id', 'id' );
    }

    public function notify() {
        return $this->belongsTo( 'App\Model\Order\InlandProductArrivedNotify', 'inland_product_arrived_notify_id', 'id' );
    }

    public function parent() {
        return $this->belongsTo( 'App\Model\Order\InlandProductArrivedNotifyProduct', 'parent_id', 'id' );
    }

    public function product() {
        return $this->belongsTo( 'App\Product', 'product_id', 'id' );
    }
}
