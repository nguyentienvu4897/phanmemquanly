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

class WrServiceQuotationProductItem extends BaseModel
{

    protected $fillable = [
        'wr_service_quotation_product_id',
        'wr_service_quotation_id',
        'product_name',
        'product_id',
        'unit_name',
        'unit_id',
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

    public function product () {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    public function product_item_device_errors() {
        return $this->hasMany(WrServiceQuotationProductItemDeviceError::class, 'wr_service_quotation_product_item_id', 'id');
    }
}
