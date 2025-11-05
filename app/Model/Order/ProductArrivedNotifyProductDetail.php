<?php

namespace App\Model\Order;

use App\BaseModel;
use App\Model\Sale\Customer;

class ProductArrivedNotifyProductDetail extends BaseModel
{
    public function inlandContractDetail() {
        return $this->belongsTo(InlandBuyContractProductDetail::class, 'inland_buy_contract_detail_id', 'id');
    }

    public function customer () {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    public function inland_order_request() {
        return $this->belongsTo(InlandOrderRequest::class, 'inland_order_request_id', 'id');
    }
}
