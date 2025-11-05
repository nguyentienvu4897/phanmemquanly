<?php

namespace App\Model\Sale;
use Illuminate\Database\Eloquent\Model;

class ServiceContractItem extends Model
{
    public function products() {
        return $this->hasMany('App\Model\Sale\ServiceContractItemProduct', 'parent_id', 'id');
    }

    public function service() {
        return $this->belongsTo('App\Model\Sale\Service', 'service_id', 'id' );
    }

    public function service_level() {
        return $this->belongsTo(ServiceLevel::class, 'service_level_id', 'id');
    }
}
