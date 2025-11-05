<?php

namespace App\Http\Requests\Sale\Firm\Order;

use App\Http\Requests\BaseRequest;

class PrincipleOrderUpdateRequest extends BaseRequest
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
        $rules = [
            'parent_contract_id' => 'required|exists:firm_contracts,id',

            'status' => 'required|in:1,2',
            'has_invoice' => 'required|in:0,1',

            'delivery_cost' => 'nullable|numeric|min:0|max:999999999999',
            'delivery_vat_percent' => 'nullable|numeric|min:0|max:100',
            'delivery_vat' => 'nullable|numeric|min:0|max:999999999999',

            'tabs' => 'required|array|min:1',
            'tabs.*.vat_percent' => 'nullable|numeric|min:0|max:100',

            'tabs.*.products' => 'required_if:tabs.*.tab_combo_product,=,0|array|min:0',
            'tabs.*.products.*.product_id' => 'required|exists:products,id',
            'tabs.*.products.*.unit_id' => 'required|exists:units,id',
            'tabs.*.products.*.quantity' => 'required|numeric|min:0|max:999999',

            'groups' => 'required|array|min:1',
            'groups.*.vat_percent' => 'nullable|numeric|min:0|max:100',

            'groups.*.products' => 'required|array|min:1',
            'groups.*.products.*.product_id' => 'required_without:groups.*.products.*.tmp_product_id|nullable|exists:products,id',
            'groups.*.products.*.unit_id' => 'required|exists:units,id',
            'groups.*.products.*.quantity' => 'required|numeric|min:0|max:999999'
        ];
        return $rules;
    }

    protected function prepareForValidation()
    {
        // Thay đổi dữ liệu trước khi chúng được xử lý bởi rules
        $this->merge([
            'department_main' => json_decode($this->input('department_main'), true),
            'tabs' => json_decode($this->input('tabs'), true),
            'groups' => json_decode($this->input('groups'), true),
        ]);
    }
}
