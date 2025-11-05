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

class WrServiceQuotationCost extends BaseModel
{

    protected $fillable = [
        'wr_service_quotation_id',
        'cost_id',
        'price',
        'warranty_price',
        'free_price',
        'not_free_price',
        'repair_price',
        'total_price',
        'note'
    ];
}
