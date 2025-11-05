<?php

namespace App\Model\Sale\Firm\Contract;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FirmContractTab extends Model
{
    protected $fillable = [
        'firm_contract_id',
        'root_firm_contract_id',
        'firm_quotation_tab_id',
        'name',
        'total_cost',
        'total_extra',
        'total_discount',
        'total_before_vat',
        'vat_percent',
        'vat_cost',
        'total_after_vat',
        'combo_campaign_id',
        'tab_combo_product'
    ];

    /**
     * @return HasMany
     */
    public function products()
    {
        return $this->hasMany(FirmContractTabProduct::class, 'parent_id', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function parent()
    {
        return $this->belongsTo(FirmContract::class, 'firm_contract_id', 'id');
    }
}
