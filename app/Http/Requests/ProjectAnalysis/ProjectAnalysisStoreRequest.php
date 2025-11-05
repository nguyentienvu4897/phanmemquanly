<?php

namespace App\Http\Requests\ProjectAnalysis;

use App\Http\Requests\BaseRequest;

/**
 * Class ProjectAnalysisStoreRequest
 * @property-read integer $project_quotation_id
 * @property-read float $total_cost
 * @property-read float $total_other_cost_before_discount
 * @property-read float $delivery_cost
 * @property-read float $cost_sale
 * @property-read float $total_other_cost_discount
 * @property-read float $delivery_cost_discount
 *
 * @property-read float $merchandise_discount_rate
 * @property-read float $service_discount_rate
 *
 * @property-read float $total_commission
 * @property-read float $commission_percent
 * @property-read float $customer_deposit
 * @property-read float $vat_customer_deposit
 * @property-read float $vat_customer_deposit_percent
 * @property-read float $commission_sub_deposit
 * @property-read float $cost_market_percent
 * @property-read float $vat_cost_market_percent
 * @property-read float $contract_business_income_tax_percent
 * @property-read float $revenue_rate_percent
 * @property-read float $revenue_rate
 * @property-read float $commission_received
 *
 * @property-read float $fee_money_slow_60_percent
 * @property-read float $fee_money_slow_120_percent
 * @property-read float $fee_money_slow_150_percent
 * @property-read float $fee_money_slow_151_percent
 *
 * @property-read float $disparity_employee_percent
 * @property-read float $disparity_head_department_percent
 * @property-read float $disparity_manager_percent
 *
 * @property-read float $commission_received_employee_percent
 * @property-read float $commission_received_head_department_percent
 * @property-read float $commission_received_manager_percent
 * @property-read float $risk_fund_percent
 * @property-read float $effect_contract_percent
 * @property-read float $capital_price
 *
 * @property-read float $fee_delivery
 * @property-read float $fee_loading
 * @property-read float $fee_install
 * @property-read float $fee_transfer
 * @property-read float $fee_profit_in_stock
 * @property-read float $fee_cost_other
 *
 * @property-read float $business_income_tax_percent
 * @property-read float $profit_in_progress_contract
 * @property-read float $commission_department_percent
 * @property-read float $commission_company_percent
 *
 * @property-read float $cpkh_percent
 * @property-read float $cpkh_cost
 * @property-read float $cptc_percent
 * @property-read float $cptc_cost
 * @property-read float $cpbqp_percent
 * @property-read float $cpbqp_cost
 * @property-read float $cpbld_percent
 * @property-read float $cpbld_cost
 * @property-read float $cp_khobac
 * @property-read float $vat_extra_cost_percent
 * @property-read float $vat_extra_cost
 * @package App\Http\Requests\ProjectAnalysis
 */
class ProjectAnalysisStoreRequest extends BaseRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'project_quotation_id' => 'required|exists:project_quotations,id',
            'pre_payment' => 'required|numeric|min:0|max:100',
            'supplier_name' => 'nullable|string',
            'quotation_type' => 'required|in:4,5',
            'source_of_capital' => 'required_if:quotation_type,5|string'
        ];
    }
}
