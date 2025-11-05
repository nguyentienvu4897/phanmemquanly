<?php

namespace App\Model\Sale;

use App\Model\Accounting\Cost;
use Illuminate\Database\Eloquent\Model;

class ServiceContractAnnexCost extends Model {

    public function cost() {
        return $this->belongsTo(Cost::class, 'cost_id', 'id');
    }

	public function contract_cost() {
        return $this->belongsTo(ServiceContractCost::class, 'service_contract_cost_id', 'id');
    }

}
