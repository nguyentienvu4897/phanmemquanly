<?php

namespace App\Http\Requests\Sale\Firm\Annex;

use App\Http\Requests\BaseRequest;

class FirmContractAnnexStoreRequest extends BaseRequest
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
    {   $rule = [
            'type' => 'required|in:3,6,10',
            'code' => 'required|unique:firm_contracts',
            'parent_contract_id' => 'required|exists:firm_contracts,id',
            'note' => 'nullable',

            'template' => 'required',
            'template_id' => 'required|exists:report_templates,id',

            'status' => 'required|in:1,2',

            'delivery_decrease_annex' => 'nullable|numeric|min:0|max:999999999999',
            'delivery_after_decrease_annex' => 'nullable|numeric|max:999999999999',
            'delivery_cost' => 'nullable|numeric|min:0|max:999999999999',

            'products' => 'nullable|array|min:1',
            'products.*.root_firm_contract_tab_id' => 'required|exists:firm_contract_tabs,id',
            'products.*.group_name' => 'required',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.contract_quantity' => 'required|numeric|min:1',
            'products.*.quantity' => 'required|numeric|min:1',
            'products.*.note' => 'nullable|numeric|min:1',

            'costs' => 'nullable|array|min:1',
            'costs.*.cost_id' => 'required|exists:costs,id',

            'revenue_costs' => 'nullable|array|min:1',
            'revenue_costs.*.cost_id' => 'required|exists:costs,id'

        ];
        if (!isset($this->costs) && !isset($this->revenue_costs) && !$this->delivery_decrease_annex) {
            $rule['products'] = 'required|array|min:1';
        }
        if (!isset($this->products) && !isset($this->revenue_costs) && !$this->delivery_decrease_annex) {
            $rule['costs'] = 'required|array|min:1';
        }
        if (!isset($this->products) && !isset($this->costs) && !$this->delivery_decrease_annex) {
            $rule['revenue_costs'] = 'required|array|min:1';
        }
        if (!isset($this->products) && !isset($this->costs) && !isset($this->revenue_costs)) {
            $rule['delivery_decrease_annex'] = 'required|min:1|max:999999999999';
        }
        return $rule;
    }
}
