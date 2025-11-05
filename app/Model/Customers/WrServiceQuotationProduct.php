<?php

namespace App\Model\Customers;

use App\BaseModel;
use App\Helpers\FilterDepartmentHelper;
use App\Model\Sale\Customer;
use App\Model\Sale\DeviceError;
use App\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WrServiceQuotationProduct extends BaseModel
{
    const WARRANTY = 0;
    const REPAIR = 1;

    protected $fillable = [
        'wr_service_quotation_id',
        'device_error_id',
        'device_error_name',
        'type',
        'handover_acceptance_record_code',
        'serial',
        'serial_id',
        'add_serial',
        'product_name',
        'product_no_sale_name',
        'product_id',
        'supplier_id',
        'discount_cost',
        'engineering_work',
        'sell_engineering_work',
        'total_cost',
        'total_sell_engineering_work',
        'engineering_work_qty',
        'handle_type',
        'sale_percent'

    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function choose_services() {
        return $this->hasMany(WrServiceQuotationProductService::class, 'wr_service_quotation_product_id', 'id');
    }

    public function choose_product_items() {
        return $this->hasMany(WrServiceQuotationProductItem::class, 'wr_service_quotation_product_id', 'id');
    }

    public function product_device_errors() {
        return $this->hasMany(WrServiceQuotationProductDeviceError::class, 'wr_service_quotation_product_id', 'id');
    }

    public function device_error () {
        return $this->belongsTo(DeviceError::class, 'device_error_id', 'id');
    }
}
