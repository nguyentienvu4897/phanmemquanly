<?php

namespace App\Model\Sale\Firm\Contract;

use App\Model\Accounting\Cost;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


/**
 * Class ProjectContractCost
 * @property integer cost_id
 * @property integer $project_contract_id
 * @property string $name
 * @property float $discount
 * @property float $value
 * @property float $value_before_discount
 * @property float $value_discount
 * @property float $value_after_discount
 * @property float $value_extra
 * @property float $company_discount_percent

 * @package App\Model\Sale
 */

class FirmContractCost extends Model
{

    protected $fillable = [
        'firm_contract_id',
        'root_firm_contract_id',
        'firm_quotation_cost_id',
        'cost_id',
        'name',
        'price',
        'allocated_price',
        'value_extra',
        'value_discount',
        'value_before_vat',
        'vat_percent',
        'vat_cost',
        'value_after_vat',
        'note',
        'sale_max_percent',
        'coefficient_cost_price',
        'company_discount_percent',
        'revenue_calculation',
        'exported',
        'standard_price',
        'net_price',
        'sale_max_percent',
        'price_type_coefficient',
        'product_type_coefficient'
    ];

    protected $appends = ['sale_max_percent'];

    /**
     * @return BelongsTo
     */
    public function cost()
    {
        return $this->belongsTo(Cost::class);
    }

    /**
     * @return BelongsTo
     */
    public function firm_contract() {
        return $this->belongsTo(FirmContract::class );
    }

    /**
     * @return float
     */
    public function getSaleMaxPercentAttribute() {
        return $this->company_discount_percent;
    }
}
