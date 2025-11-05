<?php

namespace App\Model\Sale;

use Illuminate\Database\Eloquent\Model;
use Auth;

class ContractAnnexProduct extends Model {

    public function product() {
        return $this->belongsTo('App\Product', 'product_id', 'id');
    }

	public function contract_product() {
        return $this->belongsTo(ContractProduct::class, 'contract_product_id', 'id');
    }

}
