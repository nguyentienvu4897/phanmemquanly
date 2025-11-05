<?php

namespace App\Model\Warehouse;
use Illuminate\Database\Eloquent\Model;

class OrderImportContractCost extends Model
{
    public function contract_cost() {
        return $this->belongsTo( 'App\Model\Order\BuyContractCost', 'buy_contract_cost_id', 'id' );
    }
}
