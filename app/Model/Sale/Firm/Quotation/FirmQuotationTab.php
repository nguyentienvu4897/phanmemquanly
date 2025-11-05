<?php

namespace App\Model\Sale\Firm\Quotation;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FirmQuotationTab extends Model
{
    /**
     * @return HasMany
     */
    public function products()
    {
        return $this->hasMany(FirmQuotationTabProduct::class, 'parent_id', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function parent()
    {
        return $this->belongsTo(FirmQuotation::class, 'firm_quotation_id', 'id');
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'firm_quotation_id',
        'root_firm_contract_id',
        'name',
        'total_cost',
        'vat_percent',
        'vat_cost',
        'total_after_vat',
        'combo_campaign_id',
        'tab_combo_product'
    ];
}
