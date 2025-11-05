<?php

namespace App\Model\Sale\Firm\Contract;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FirmContractGroup extends Model
{
    protected $fillable = [
        'firm_contract_id',
        'firm_quotation_group_id',
        'total_cost',
        'total_extra',
        'total_discount',
        'total_before_vat',
        'vat_percent',
        'vat_cost',
        'total_after_vat'
    ];

    /**
     * @return HasMany
     */
    public function products () {
        return $this->hasMany(FirmContractGroupProduct::class, 'parent_id', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function parent() {
        return $this->belongsTo(FirmContract::class, 'firm_contract_id', 'id');
    }

}
