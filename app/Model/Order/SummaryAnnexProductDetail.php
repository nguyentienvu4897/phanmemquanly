<?php

namespace App\Model\Order;
use Illuminate\Database\Eloquent\Model;

class SummaryAnnexProductDetail extends Model
{
    public function order_request() {
        return $this->belongsTo('App\Model\Order\OrderRequest', 'request_id', 'id' );
    }

    public function customers() {
        return $this->hasMany('App\Model\Order\SummaryAnnexProductCustomerDetail', 'parent_id', 'id');
    }
}
