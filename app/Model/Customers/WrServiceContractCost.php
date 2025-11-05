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

class WrServiceContractCost extends BaseModel
{

    protected $fillable = [
        'wr_service_contract_id',
        'cost_id',
        'price',
        'warranty_price',
        'free_price',
        'not_free_price',
        'repair_price',
        'repair_price_contract',
        'total_price',
        'note',
        'repair_price_extra',
        'discount_value_repair',
        'repair_price_before_vat',
        'repair_price_annex',
    ];
}
