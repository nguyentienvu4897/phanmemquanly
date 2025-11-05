<?php

namespace App\Model\ShippingQuote;

use App\BaseModel;

class SummaryShippingSupplierPrice extends BaseModel
{
    protected $guarded = [];

    public function cont_nation() {
        return $this->hasMany(SummaryShippingSpecificationPrice::class, 'summary_shipping_supplier_price_id', 'id')
            ->where('type_id', 1)
            ->where('fee_id', 1);
    }

    public function cont() {
        return $this->hasMany(SummaryShippingSpecificationPrice::class, 'summary_shipping_supplier_price_id', 'id')
            ->where('type_id', 1)
            ->where('fee_id', 2);
    }

    public function separate() {
        return $this->hasMany(SummaryShippingSpecificationPrice::class, 'summary_shipping_supplier_price_id', 'id')
            ->where('type_id', 2)
            ->where('fee_id', 1);
    }

    public function separate_port() {
        return $this->hasMany(SummaryShippingSpecificationPrice::class, 'summary_shipping_supplier_price_id', 'id')
            ->where('type_id', 2)
            ->where('fee_id', 2);
    }
}