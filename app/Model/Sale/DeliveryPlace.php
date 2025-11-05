<?php

namespace App\Model\Sale;

use App\BaseModel;

class DeliveryPlace extends BaseModel
{
    public function customer() {
        return $this->belongsTo('App\Model\Sale\Customer','customer_id','id');
    }

    public function nation() {
        return $this->belongsTo('App\Model\Common\Nation','nation_id','id');
    }

    public function province() {
        return $this->belongsTo('App\Model\Common\Province','province_id','id');
    }

    public function district() {
        return $this->belongsTo('App\Model\Common\District','district_id','id');
    }

    public function ward() {
        return $this->belongsTo('App\Model\Common\Ward','ward_id','id');
    }

    public function hamlet() {
        return $this->belongsTo('App\Model\Common\Hamlet','hamlet_id','id');
    }

    public function getAddressAttribute($value) {
        return ($this->apartment_number ? $this->apartment_number.", " : "").
        ($this->hamlet ? trim($this->hamlet->name).", " : "").
            ($this->ward ? trim($this->ward->name).", " : "").
            ($this->district ? trim($this->district->name).", " : "").
            ($this->province ? trim($this->province->name).", " : "").
            ($this->nation ? trim($this->nation->name) : "");
    }
}
