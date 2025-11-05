<?php

namespace App\Model\Sale;

use App\Model\Warehouse\ExportModel;
use App\Model\Warehouse\ProductExportRequestDetail;
use App\Model\Warehouse\WarehouseExportRequestDetail;

class ProjectContractGroupProduct extends BaseQuotationProduct
{
    protected $fillable = [
        'parent_id',
        'project_contract_id',
        'product_id',
        'product_name',
        'code',
        'tmp_product_id',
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
        'guarantee',
        'guarantee_type',
        'sale_max_percent',
        'qty',
        'exported_qty',
        'price',
        'allocated_price',
        'total_cost',
        'extra_cost',
        'cost_after_extra',
        'price_with_extra'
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
