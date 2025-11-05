<?php

namespace App\Model\Customers;

use App\BaseModel;
use App\Helpers\FilterDepartmentHelper;
use App\Model\Sale\Customer;
use App\Model\Sale\Service;
use App\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WrServiceQuotationExtendProductService extends BaseModel
{

    protected $fillable = [
        'wr_service_quotation_extend_product_id',
        'wr_service_quotation_id',
        'level_id',
        'service_id',
        'service_name',
        'level_name',
        'quantity',
        'price',
        'total_sell_price',
        'total_price',
        'discount_cost',
        'note',
        'sale_percent',

        
    ];

    public function products () {
        return $this->hasMany(WrServiceQuotationExtendProductServiceItem::class, 'wr_service_quotation_extend_product_service_id', 'id');
    }

    public function service () {
        return $this->belongsTo(Service::class, 'service_id', 'id');
    }
}
