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

class WrServiceQuotationExtendProductServiceItem extends BaseModel
{

    protected $fillable = [
        'wr_service_quotation_extend_product_service_id',
        'wr_service_quotation_id',
        'product_id',
        'unit_id',
        'qty',
        'discount_cost',
        'price',
        'total_price',
        'note',
        'sale_percent',
        
    ];
}
