<?php

namespace App\Model\Sale\Firm\Quotation;

use Illuminate\Database\Eloquent\Model;
use App\Product;
use App\Model\Product\TmpProduct;
use App\Model\Product\Unit;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FirmQuotationGroup extends Model
{
    /**
     * @return HasMany
     */
    public function products () {
        return $this->hasMany(FirmQuotationGroupProduct::class, 'parent_id', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function parent() {
        return $this->belongsTo(FirmQuotation::class, 'firm_quotation_id', 'id');
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'firm_quotation_id',
        'total_cost',
        'vat_percent',
        'vat_cost',
        'total_after_vat'
    ];
}
