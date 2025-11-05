<?php

namespace App\Model\Sale\Firm\SupportAccounting;

use App\BaseModel;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class FirmSupportAccounting extends BaseModel
{
    protected $table = "firm_support_accounting";

    protected $fillable = [
        "contractable_id",
        "contractable_type",
        "source_of_capital",
        "minimum_effective_performance_of_contract",
        'actual_effective_performance_of_contract',
        'status',

        "price_total",
        "price_product",
        "price_service_pack",
        "price_repair_service",
        "price_other_cost",
        "price_delivery_cost",

        "extra_total",
        "extra_product",
        "extra_service_pack",
        "extra_repair_service",
        "extra_other_cost",
        "extra_delivery_cost",

        "discount_total",
        "discount_product",
        "discount_service_pack",
        "discount_repair_service",
        "discount_other_cost",
        "discount_delivery_cost",

        "before_vat_total",
        "before_vat_product",
        "before_vat_service_pack",
        "before_vat_repair_service",
        "before_vat_other_cost",
        "before_vat_delivery_cost",

        'total_vat',
        'total_after_vat',

        "discount_rate_total",
        "discount_rate_product",
        "discount_rate_service_pack",
        "discount_rate_repair_service",
        "discount_rate_other_cost",
        "discount_rate_delivery_cost",

        "net_price_total",
        "net_price_product",
        "net_price_service_pack",
        "net_price_repair_service",
        "net_price_other_cost",
        "net_price_delivery_cost",

        "market_costs_percent",
        "total_market_costs",
        "market_costs",

        "adjust_price_before_vat",
        "adjust_price_discount",
        "adjust_price_market_cost",
        "vat_extra_cost_percent",
        "vat_extra_cost",
        "adjust_price_after_vat",

        'redundancy_cost',
        'bonus_contract_before_vat',
        'bonus_contract',
        'additional_cost_contract',

        "market_cost_fo_business_percent",
        "market_cost_fo_business",
        "cost_for_market_cost",
        "market_cost_extra",

        "discount_rate_before_vat_percent",
        "discount_rate_before_vat",
        "discount_tndn_percent",
        'tndn_vat',
        'discount_rate_after_vat',

        "tndn_percent",
        "delivery_tndn",
        "delivery_after_vat",

        "total_contract_received",
        "commission_sale",

        "cost_price",
        "cost_price_vat",
        "cost_price_after_vat",

        'total_contract_execution_costs',
        "contract_execution_costs",

        "gross_profit",
        "contract_tndn",
        "gross_profit_final",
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
        return $this->hasMany(FirmSupportAccountingDepartment::class);
    }

    /**
     * @return HasOne
     */
    public function department_main()
    {
        return $this->hasOne(FirmSupportAccountingDepartment::class)->where('is_main', true);
    }

    /**
     * @return HasMany
     */
    public function departments_support()
    {
        return $this->hasMany(FirmSupportAccountingDepartment::class)->where('is_main', false);
    }

    /**
     * @return HasOne
     */
    public function department_request()
    {
        return $this->hasOne(FirmSupportAccountingDepartmentDetail::class)->where('type', 2);
    }

    /**
     * @return HasOne
     */
    public function department_approved()
    {
        return $this->hasOne(FirmSupportAccountingDepartmentDetail::class)->where('type', 3);
    }

    /**
     * @return HasOne
     */
    public function department_details()
    {
        return $this->hasOne(FirmSupportAccountingDepartmentDetail::class);
    }

    /**
     * @return HasMany
     */
    public function employees()
    {
        return $this->hasMany(FirmSupportAccountingEmployee::class);
    }

}
