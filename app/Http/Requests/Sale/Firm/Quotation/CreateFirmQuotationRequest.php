<?php

namespace App\Http\Requests\Sale\Firm\Quotation;

use App\Http\Requests\BaseRequest;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

class CreateFirmQuotationRequest extends BaseRequest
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

    protected function prepareForValidation()
    {
        $this->merge([
            'tabs' => $this->has('tabs') ? json_decode($this->tabs, true) : [],
            'groups' => $this->has('groups') ? json_decode($this->groups, true) : [],
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rule =  [
            'quotation_type' => 'required|in:1,2,3',
            'customer_type' => 'required|in:1,2',
            'customer_id' => [
                Rule::exists('customers', 'id')->where(function ($query) {
                    $query->where('status', '<>', 0);
                }),
            ],
            'customer_name' => 'required',
            'customer_address' => 'required',
            'customer_mobile' => 'nullable',

            'customer_contact_id' => 'required_if:customer_type,2',
            'customer_contact_name' => 'nullable',
            'customer_contact_phone' => 'nullable',

            'price_type' => 'required',
            'status' => 'required|in:1,2',
            'footer' => 'nullable',

            'delivery_place_id' => 'required|exists:delivery_places,id',
            'delivery_place' => 'required|max:255',
            'delivery_ward' => 'nullable|exists:wards,id',

            'total_product_cost' => 'required|numeric|min:0|max:999999999999999',
            'total_product_vat' => 'required|numeric|min:0|max:999999999999999',
            'total_product_after_vat' => 'required|numeric|min:0|max:999999999999999',

            'total_revenue_cost' => 'required|numeric|min:0|max:999999999999',
            'total_revenue_vat' => 'required|numeric|min:0|max:999999999999',
            'total_revenue_after_vat' => 'required|numeric|min:0|max:999999999999',

            'total_other_cost' => 'required|numeric|min:0|max:999999999999',
            'total_other_vat' => 'required|numeric|min:0|max:999999999999',
            'total_other_after_vat' => 'nullable|numeric|min:0|max:999999999999',

            'delivery_cost' => 'nullable|numeric|min:0|max:999999999999',
            'delivery_vat_percent' => 'nullable|numeric|min:0|max:100',
            'delivery_vat' => 'nullable|numeric|min:0|max:999999999999',

            'total_cost' => 'required|numeric|min:0|max:999999999999999',
            'total_vat' => 'required|numeric|min:0|max:999999999999999',
            'total_after_vat' => 'required|numeric|min:0|max:999999999999999',

            'tabs' => 'nullable|array|min:1',
            'tabs.*.name' => 'required|distinct',
            'tabs.*.quotation_template_id' => 'nullable|exists:quotation_templates,id',
            'tabs.*.total_cost' => 'required|numeric|min:0|max:999999999999',
            'tabs.*.vat_percent' => 'nullable|numeric|min:0|max:100',

            'tabs.*.products' => 'required_if:tabs.*.tab_combo_product,=,0|array|min:1',
            'tabs.*.products.*.product_id' => 'required_without:tabs.*.products.*.tmp_product_id|nullable|exists:products,id',
            'tabs.*.products.*.tmp_product_id' => 'required_without:tabs.*.products.*.product_id|nullable|exists:tmp_products,id',
            'tabs.*.products.*.unit_id' => 'required|exists:units,id',
            'tabs.*.products.*.price' => 'required|numeric|min:0',
            'tabs.*.products.*.quantity' => 'required|numeric|min:0|max:999999',

            'groups' => 'nullable|array|min:1',
            'groups.*.total_cost' => 'required|numeric|min:0|max:999999999999',
            'groups.*.vat_percent' => 'nullable|numeric|min:0|max:100',

            'groups.*.products' => 'required|array|min:1',

            'groups.*.products.*.product_id' => 'required_without:groups.*.products.*.tmp_product_id|nullable|exists:products,id',
            'groups.*.products.*.tmp_product_id' => 'required_without:groups.*.products.*.product_id|nullable|exists:tmp_products,id',
            'groups.*.products.*.unit_id' => 'required|exists:units,id',
            'groups.*.products.*.price' => 'required|numeric|min:0',
            'groups.*.products.*.quantity' => 'required|numeric|min:0|max:999999',

            'costs.*.cost_id' => 'required|exists:costs,id|distinct',
            'costs.*.price' => 'required|numeric|min:0|max:999999999999',
            'costs.*.vat_percent' => 'nullable|numeric|min:0|max:100',

            'revenue_costs.*.cost_id' => 'required|exists:costs,id|distinct',
            'revenue_costs.*.price' => 'required|numeric|min:0|max:999999999999',
            'revenue_costs.*.vat_percent' => 'nullable|numeric|min:0|max:100',

            'customer_demands' => 'required|array',

            'attachments' => 'nullable|array',
            'attachments.*' => 'required|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg|max:13048',
        ];

        return $rule;
    }
}
