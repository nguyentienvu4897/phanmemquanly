<?php
namespace App\Model\Common;
use App\BaseModel;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Regulation extends BaseModel
{
    protected $fillable = [
        'objectable_id',
        'objectable_type',
        'condition_type',
        'condition_sale_type',
        'condition_compare_operator',
        'condition_compare_type',
        'condition_compare_value_start',
        'condition_compare_value_end_operator',
        'condition_compare_value_end',
        'change_approver',
        'month_percent',
        'month_type',
        'after_commission_percent',
        'after_commission_type',
        'conditions_commissions',
        'department_percent',
        'part_percent',
        'employee_percent',
        'department_support_percent',
        'department_bonus_contract_percent',
        'part_bonus_contract_percent',
        'employee_bonus_contract_percent',
        'risk_fund_percent'
    ];

    /**
     * @param $value
     * @return string
     */
    public function getCreatedAtAttribute($value)
    {
        return Carbon::parse($value)->format('d/m/Y');
    }

    /**
     * @param $value
     * @return string
     */
    public function getUpdatedAtAttribute($value)
    {
        return Carbon::parse($value)->format('d/m/Y');
    }

    /**
     * @return HasMany
     */
    public function productTypes()
    {
        return $this->hasMany(RegulationProductType::class);
    }

    public function syncProductTypes($product_types)
    {
        $this->productTypes()->delete();
        foreach ($product_types as $product_type) {
            $row = new RegulationProductType();
            $row->regulation_id = $this->id;
            $row->product_type = $product_type;
            $row->save();
        }
    }
}
