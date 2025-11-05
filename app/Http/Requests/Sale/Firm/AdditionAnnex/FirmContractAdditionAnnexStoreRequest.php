<?php

namespace App\Http\Requests\Sale\Firm\AdditionAnnex;

use App\Http\Requests\BaseRequest;

class FirmContractAdditionAnnexStoreRequest extends BaseRequest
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
            'type' => 'required|in:2,5,9',
            'code' => 'required|unique:firm_contracts',
            'parent_contract_id' => 'required|exists:firm_contracts,id',
            'firm_quotation_id' => 'required|exists:firm_quotations,id',

            'template' => 'nullable',
            'template_print_product' => 'nullable',

            'status' => 'required|in:1,2',

            'delivery_extra' => 'nullable|numeric|min:0|max:999999999999',
            'delivery_discount_percent' => 'nullable|numeric|min:0|max:100',
            'delivery_discount' => 'nullable|numeric|min:0|max:999999999999',

            'tabs' => 'nullable|array|min:1',
            'tabs.*.firm_quotation_tab_id' => 'required|exists:firm_quotation_tabs,id',

//            'tabs.*.products' => 'required|array|min:1',
            'tabs.*.products' => 'required_without:tabs.*.tab_combo_product|array|min:1',

            'tabs.*.products.*.firm_quotation_tab_product_id' => 'required|exists:firm_quotation_tab_products,id',
            'tabs.*.products.*.product_id' => 'required|exists:products,id',
            'tabs.*.products.*.unit_id' => 'required|exists:units,id',
            'tabs.*.products.*.price_extra' => 'nullable|numeric|min:0',

            'groups' => 'nullable|array|min:1',
            'groups.*.firm_quotation_group_id' => 'required|exists:firm_quotation_groups,id',

            'groups.*.products' => 'required|array|min:1',
            'groups.*.products.*.firm_quotation_group_product_id' => 'required|exists:firm_quotation_group_products,id',
            'groups.*.products.*.product_id' => 'required|exists:products,id',
            'groups.*.products.*.unit_id' => 'required|exists:units,id',
            'groups.*.products.*.price_extra' => 'nullable|numeric|min:0',

            'costs.*.firm_quotation_cost_id' => 'nullable|exists:firm_quotation_costs,id',
            'costs.*.value_extra' => 'nullable|numeric|min:0',
            'costs.*.value_discount' => 'nullable|numeric|min:0',

            'revenue_costs.*.firm_quotation_cost_id' => 'required|exists:firm_quotation_costs,id',
            'revenue_costs.*.value_extra' => 'nullable|numeric|min:0',
            'revenue_costs.*.value_discount' => 'nullable|numeric|min:0',

            'market_costs' => 'nullable|array|min:1',
            'market_costs.*.amount' => 'required|numeric|min:0|max:999999999999',

            'contract_process_payments' => 'nullable|array|min:1',
            'contract_process_payments.*.amount' => 'required|numeric|min:0|max:999999999999',
            'contract_process_payments.*.percent' => 'required|numeric|min:1|max:100',
            'contract_process_payments.*.addition_content' => 'nullable|string',
        ];
    }
}
