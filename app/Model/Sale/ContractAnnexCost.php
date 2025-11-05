<?php

namespace App\Model\Sale;

use App\Model\Accounting\Cost;
use Illuminate\Database\Eloquent\Model;

class ContractAnnexCost extends Model {

    public function cost() {
        return $this->belongsTo(Cost::class, 'cost_id', 'id');
    }

	public function contract_cost() {
        return $this->belongsTo(ContractCost::class, 'contract_cost_id', 'id');
    }

}
