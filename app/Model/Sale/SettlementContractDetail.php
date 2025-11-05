<?php

namespace App\Model\Sale;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class SettlementContractDetail extends Model
{
    protected $table = "settlement_contract_detail";

    protected $fillable = [
        "settlement_contract_id",
        "contractable_id",
        "contractable_type",
        "type",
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

        "after_discount_total",
        "after_discount_percent",
        "after_discount_product",
        "after_discount_service_pack",
        "after_discount_repair_service",
        "after_discount_other_cost",
        "after_discount_delivery_cost",

        "commission_cost",
        "commission_cost_percent",
        "take_from_extra",
        "vat_extra_cost_percent",
        "vat_extra_cost",
        "commission_cost_reduce",
        "customer_extra_cost",
        "customer_cost",
        "market_development_percent",
        "market_development_cost",
        "tndn_tax",
        "tndn",
        "cptt_tax",
        "market_development_tax",
        "employee_get_before_tndn",
        "employee_get",

        "gain_from_contract",
        "sale_commission",
        "commission_get_percent",
        "commission_get",
        "capital_cost",

        "total_contract_execution_costs",
        "contract_execution_costs",
        "gross_profit",
        "gross_profit_tax",
        "contract_tndn",
        "interest_after_tax",
        "effective_performance_of_contract"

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
        return $this->hasMany(SettlementContractDepartment::class, 'settlement_contract_detail_id');
    }

    /**
     * @return HasOne
     */
    public function department_main()
    {
        return $this->hasOne(SettlementContractDepartment::class, 'settlement_contract_detail_id')->where('is_main', true);
    }

    /**
     * @return HasMany
     */
    public function departments_support()
    {
        return $this->hasMany(SettlementContractDepartment::class, 'settlement_contract_detail_id')->where('is_main', false);
    }

    /**
     * @return HasMany
     */
    public function employees()
    {
        return $this->hasMany(SettlementContractEmployee::class);
    }

}
