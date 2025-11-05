<?php

namespace App\Model\ShippingQuote;

use App\BaseModel;

class SummaryShippingSpecificationPrice extends BaseModel
{
    protected $guarded = [];

    public function fees() {
        return $this->hasMany(SummaryShippingDetailSpecificationPrice::class, 'summary_shipping_specification_id', 'id');
    }
}