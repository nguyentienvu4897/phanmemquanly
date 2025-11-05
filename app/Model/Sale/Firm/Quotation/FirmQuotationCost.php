<?php

namespace App\Model\Sale\Firm\Quotation;

use App\Model\Accounting\Cost;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FirmQuotationCost extends Model
{
    /**
     * @return BelongsTo
     */
    public function cost() {
        return $this->belongsTo(Cost::class, 'cost_id', 'id' );
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'firm_quotation_id',
        'cost_id',
        'name',
        'price',
        'vat_percent',
        'vat_cost',
        'value_after_vat',
        'note',
        'revenue_calculation'
    ];
}
