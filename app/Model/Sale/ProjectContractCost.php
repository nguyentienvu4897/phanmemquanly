<?php

namespace App\Model\Sale;

use App\Model\Accounting\Cost;
use Illuminate\Database\Eloquent\Model;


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

class ProjectContractCost extends Model
{

    protected $fillable = [
        'project_contract_id',
        'cost_id',
        'name',
        'discount',
        'value_after_vat',
        'price',
        'value_discount',
        'value_extra',
        'vat_percent',
        'vat_cost',
        'revenue_calculation',
        'company_discount_percent'
    ];

    public function cost()
    {
        return $this->belongsTo(Cost::class);
    }
}
