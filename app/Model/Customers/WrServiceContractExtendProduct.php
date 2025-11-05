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

class WrServiceContractExtendProduct extends BaseModel
{

    protected $fillable = [
        'wr_service_contract_id',
        'product_name',
        'product_id',
        'handover_acceptance_record_code',
        'serial',
        'serial_old',
        'serial_id',
        'add_serial',
        'type',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function services () {
        return $this->hasMany(WrServiceContractExtendProductService::class, 'wr_service_contract_extend_product_id', 'id');
    }

}
