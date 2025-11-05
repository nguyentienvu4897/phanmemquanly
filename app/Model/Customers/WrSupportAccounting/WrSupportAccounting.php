<?php

namespace App\Model\Customers\WrSupportAccounting;

use App\BaseModel;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class WrSupportAccounting extends BaseModel
{
    protected $table = "wr_support_accounting";

    protected $fillable = [
        "contractable_id",
        "contractable_type",
        "source_of_capital",
        "minimum_effective_performance_of_contract",
        'actual_effective_performance_of_contract',
        'status',

        "price_total",
        "price_repair_total",
        "price_repair_work",
        "price_repair_service",
        "price_repair_product",
        "price_product",
        "price_other_cost",
        "price_delivery_cost",

        "extra_total",
        "extra_repair_total",
        "extra_repair_work",
        "extra_repair_service",
        "extra_repair_product",
        "extra_product",
        "extra_other_cost",
        "extra_delivery_cost",

        "after_extra_total",
        "after_extra_repair_total",
        "after_extra_repair_work",
        "after_extra_repair_service",
        "after_extra_repair_product",
        "after_extra_product",
        "after_extra_other_cost",
        "after_extra_delivery_cost",

        "discount_repair_total",
        'discount_repair_work',
        'discount_repair_service',
        'discount_repair_product',

        'after_discount_total',
        'after_discount_repair_total',
        'after_discount_repair_work',
        'after_discount_repair_service',
        'after_discount_repair_product',
        'after_discount_product',
        'after_discount_other_cost',
        'after_discount_delivery_cost',

        'discount_on_contract_total',
        'discount_on_contract_repair',
        'discount_on_contract_product',
        'discount_on_contract_other_cost',
        'discount_on_contract_delivery_cost',


        "before_vat_total",
        "before_vat_repair",
        "before_vat_product",
        "before_vat_other_cost",
        "before_vat_delivery_cost",

        'total_vat',
        'total_after_vat',

        "discount_by_price_total",
        "discount_by_price_repair_total",
        "discount_by_price_repair_work",
        "discount_by_price_repair_service",
        "discount_by_price_repair_product",

        'after_discount_price_total',
        'after_discount_price_repair_total',
        'after_discount_price_repair_work',
        'after_discount_price_repair_service',
        'after_discount_price_repair_product',
        'after_discount_price_product',
        'after_discount_price_other_cost',
        'after_discount_price_delivery_cost',

        'quota_discount_total',
        'quota_discount_repair_total',
        'quota_discount_repair_work',
        'quota_discount_repair_service',
        'quota_discount_repair_product',
        'quota_discount_product',
        'quota_discount_other_cost',
        'quota_discount_delivery_cost',

        "net_price_total",
        "net_price_repair_total",
        "net_price_repair_work",
        "net_price_repair_service",
        "net_price_repair_product",
        "net_price_product",
        "net_price_other_cost",

        "market_cost_percent",
        "market_cost",
        "cost_for_market_cost",

        "remaining_quota",
        "discount_rate_before_vat",
        "discount_rate_after_vat",

        'contract_performance_bonus_before_vat',
        'personal_income_tax',
        'contract_performance_bonus_after_vat',

        "business_expense",
        "contingency_expense_percent",
        "contingency_expense",
        "total_contract_received",
        "commission_sale",

        "contract_tndn",
        "tndn_percent_config",

        "cost_price",
        "cost_price_vat",
        "cost_price_after_vat",

        'total_contract_execution_costs',
        "contract_execution_costs",

        "gross_profit",
        "gross_profit_final",
        'effective_performance_of_contract'
    ];

    /**
     * @return MorphTo
     */
    public function contractable()
    {
        return $this->morphTo();
    }

    /**
     * @return HasMany
     */
    public function departments()
    {
        return $this->hasMany(WrSupportAccountingDepartment::class);
    }

    /**
     * @return HasOne
     */
    public function department_main()
    {
        return $this->hasOne(WrSupportAccountingDepartment::class)->where('is_main', true);
    }

    /**
     * @return HasMany
     */
    public function departments_support()
    {
        return $this->hasMany(WrSupportAccountingDepartment::class)->where('is_main', false);
    }

    /**
     * @return HasOne
     */
    public function department_request()
    {
        return $this->hasOne(WrSupportAccountingDepartmentDetail::class)->where('type', 2);
    }

    /**
     * @return HasOne
     */
    public function department_approved()
    {
        return $this->hasOne(WrSupportAccountingDepartmentDetail::class)->where('type', 3);
    }

    /**
     * @return HasOne
     */
    public function department_details()
    {
        return $this->hasOne(WrSupportAccountingDepartmentDetail::class);
    }

    /**
     * @return HasMany
     */
    public function employees()
    {
        return $this->hasMany(WrSupportAccountingEmployee::class);
    }

}
