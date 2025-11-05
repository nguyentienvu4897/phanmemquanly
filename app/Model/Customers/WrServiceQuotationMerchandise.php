<?php

namespace App\Model\Customers;

use App\BaseModel;
use App\Helpers\FilterDepartmentHelper;
use App\Model\Sale\Customer;
use App\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WrServiceQuotationMerchandise extends BaseModel
{

    protected $fillable = [
        'wr_service_quotation_id',
        'product_id',
        'product_name',
        'brand_id',
        'brand_name',
        'model_id',
        'model_name',
        'origin_id',
        'origin_name',
        'unit_id',
        'qty',
        'price',
        'amount',
        'in_stock',
        'prepick_qty',
        
    ];

    public function product () {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }
}
