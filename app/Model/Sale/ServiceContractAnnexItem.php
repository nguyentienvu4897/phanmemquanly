<?php

namespace App\Model\Sale;

use Illuminate\Database\Eloquent\Model;

class ServiceContractAnnexItem extends Model {

    public function service() {
        return $this->belongsTo(Service::class, 'service_id', 'id');
    }

	public function contract_item() {
        return $this->belongsTo(ServiceContractItem::class, 'service_contract_item_id', 'id');
    }

}
