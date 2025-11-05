<?php

namespace App\Model\Sale\Firm\Contract;

use App\Model\Sale\BaseQuotationProduct;

class FirmContractGroupProduct extends BaseQuotationProduct
{
    protected $fillable = [
        'parent_id',
        'firm_contract_id',
        'firm_quotation_group_product_id',
        'product_id',
        'product_name',
        'code',
        'model_id',
        'model_name',
        'brand_id',
        'brand_name',
        'origin_id',
        'origin_name',
        'product_attributes',
        'extend_attributes',
        'standard_accessories',
        'unit_id',
        'unit_name',
        'unit_coefficient',
        'avatar',
        'note',
        'guarantee',
        'guarantee_type',
        'quantity',
        'price',
        'price_extra',
        'price_with_extra',
        'sale_max_percent',
        'total_cost'
    ];

    public function real_product()
    {
        return $this->belongsTo('App\Product', 'product_id', 'id');
    }

    public function tmp_product()
    {
        return $this->belongsTo('App\Model\Product\TmpProduct', 'tmp_product_id', 'id');
    }
}
