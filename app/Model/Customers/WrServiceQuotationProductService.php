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

class WrServiceQuotationProductService extends BaseModel
{

    protected $fillable = [
        'wr_service_quotation_product_id',
        'wr_service_quotation_id',
        'cost_name',
        'cost_id',
        'discount_cost',
        'price',
        'sell_price',
        'total_cost',
        'total_sell_price',
        'quantity',
        'time_to_has',
        'note',
        'sale_percent'
    ];

    public function product_service_device_errors() {
        return $this->hasMany(WrServiceQuotationProductServiceDeviceError::class, 'wr_service_quotation_product_service_id', 'id');
    }
}
