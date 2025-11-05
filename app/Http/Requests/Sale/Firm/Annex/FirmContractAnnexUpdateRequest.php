<?php

namespace App\Http\Requests\Sale\Firm\Annex;

use App\Http\Requests\BaseRequest;

class FirmContractAnnexUpdateRequest extends BaseRequest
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
    }
}
