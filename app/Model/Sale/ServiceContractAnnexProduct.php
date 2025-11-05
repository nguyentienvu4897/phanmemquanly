<?php

namespace App\Model\Sale;

use Illuminate\Database\Eloquent\Model;
use Auth;

class ServiceContractAnnexProduct extends Model {

    public function product() {
        return $this->belongsTo('App\Product', 'product_id', 'id');
    }

	public function contract_product() {
        return $this->belongsTo(ServiceContractItemProduct::class, 'service_contract_item_product_id', 'id');
    }

}
