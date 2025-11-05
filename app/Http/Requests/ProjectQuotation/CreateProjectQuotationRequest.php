<?php

namespace App\Http\Requests\ProjectQuotation;

use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;

class CreateProjectQuotationRequest extends BaseRequest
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
        $is_template = $this->is_template;
        if ($is_template) {
            $rules = [
                'template_quotation_name' => 'required',
                'template_attachments' => 'nullable|array|min:1',
                'template_attachments.*' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240'
            ];
        } else {
            $rules = [
                'price_type' => 'required',
                'date_of_entering' => 'required|numeric|min:1|max:9999',
                'customer_contact_id' => [
                    Rule::requiredIf($this->customer_type == 2)
                ],
                'customer_id' => [
                    Rule::exists('customers', 'id')->where(function ($query) {
                        $query->where('status', '<>', 0);
                    }),
                ],
                'customer_address' => 'required',
                'customer_mobile' => 'nullable',
                'note' => 'nullable|max:255',
                'status' => 'required|in:1,3,4',
                'approver_id' => 'nullable|required_if:quotation_type,5|exists:employees,id',

                'delivery_place' => 'required|max:255',
                'delivery_place_id' => 'required|exists:delivery_places,id',
                'delivery_ward' => 'nullable|exists:wards,id',

                'department_main' => 'required',
                'department_main.employees' => 'required',
                'department_main.employees.*.employee_id' => 'required|exists:employees,id',
                'department_main.employees.*.contribution_rate' => 'required|min:1',

                'departments_support' => 'nullable',
                'departments_support.*.department_id' => 'nullable|exists:departments,id',
                'departments_support.*.employees' => 'nullable',
                'departments_support.*.employees.*.employee_id' => 'required|exists:employees,id',
                'departments_support.*.employees.*.contribution_rate' => 'required|min:1',
            ];
        }

        return array_merge($rules, [
            'total_cost' => 'required|numeric|min:0|max:999999999999',
            'total_extra_cost' => 'required|numeric|min:0|max:999999999999',
            'sale_invoice' => 'required|numeric|min:0|max:999999999999',
            'cost_after_sale' => 'required|numeric|min:0|max:999999999999',
            'cost_before_vat' => 'required|numeric|min:0|max:999999999999',
            'vat_cost' => 'required|numeric|min:0|max:999999999999',
            'cost_after_vat' => 'required|numeric|min:0|max:999999999999',

            'total_other_cost' => 'required|numeric|min:0|max:999999999999',
            'total_other_cost_value_extra' => 'required|numeric|min:0|max:999999999999',
            'total_other_cost_value_discount' => 'required|numeric|min:0|max:999999999999',
            'total_other_cost_after_discount' => 'required|numeric|min:0|max:999999999999',
            'total_other_cost_before_vat' => 'required|numeric|min:0|max:999999999999',
            'total_other_cost_vat' => 'nullable|numeric|min:0|max:999999999999',
            'total_other_cost_after_vat' => 'required|numeric|min:0|max:999999999999',

            'delivery_cost' => 'required|numeric|min:0|max:999999999999',
            'delivery_cost_extra' => 'required|numeric|min:0|max:999999999999',
            'delivery_cost_discount_percent' => 'required|numeric|min:0|max:100',
            'delivery_cost_discount' => 'required|numeric|min:0|max:999999999999',
            'delivery_cost_after_discount' => 'required|numeric|min:0|max:999999999999',
            'delivery_vat_percent' => 'required|numeric|min:0|max:100',
            'delivery_vat_cost' => 'required|numeric|min:0|max:999999999999',
            'delivery_cost_after_vat' => 'required|numeric|min:0|max:999999999999',

            'total_cost_all' => 'required|numeric|min:0|max:999999999999',
            'total_extra_price' => 'required|numeric|min:0|max:999999999999',
            'total_discount_price' => 'required|numeric|min:0|max:999999999999',
            'total_cost_all_after_discount' => 'nullable|numeric|min:0|max:999999999999',
            'vat_extra_cost_percent' => 'required|numeric|min:0|max:100',
            'vat_extra_cost' => 'required|numeric|min:0|max:999999999999',
            'commission_cost_percent' => 'required|numeric|min:0|max:100',
            'cost_for_commission' => 'required|numeric|min:0|max:999999999999',
            'commission_cost' => 'required|numeric|min:0|max:999999999999',
            'total_before_vat' => 'nullable|numeric|min:0|max:999999999999',
            'total_vat_cost' => 'required|numeric|min:0|max:999999999999',
            'payed_cost' => 'required|numeric|min:0|max:999999999999',

            'footer' => 'nullable',

            'tabs' => 'required|array|min:1',
            'tabs.*.name' => 'required|distinct',

            'tabs.*.total_cost' => 'required|numeric|min:0|max:999999999999',
            'tabs.*.total_extra_cost' => 'required|numeric|min:0|max:999999999999',
            'tabs.*.cost_after_extra' => 'required|numeric|min:0|max:999999999999',
            'tabs.*.sale_invoice' => 'required|numeric|min:0|max:999999999999',
            'tabs.*.cost_after_sale' => 'required|numeric|min:0|max:999999999999',
            'tabs.*.cost_before_vat' => 'required|numeric|min:0|max:999999999999',
            'tabs.*.vat_percent' => 'required|numeric|min:0|max:100',
            'tabs.*.vat_cost' => 'required|numeric|min:0|max:999999999999',
            'tabs.*.cost_after_vat' => 'required|numeric|min:0|max:999999999999',
            'tabs.*.quotation_template_id' => 'nullable|exists:quotation_templates,id',

            'tabs.*.products.*.product_id' => 'required_without:tabs.*.products.*.tmp_product_id|nullable|exists:products,id',
            'tabs.*.products.*.tmp_product_id' => 'required_without:tabs.*.products.*.product_id|nullable|exists:tmp_products,id',
            'tabs.*.products.*.unit_id' => 'required|exists:units,id',
            'tabs.*.products.*.price' => 'required|numeric|min:0',
            'tabs.*.products.*.extra_cost' => 'required|numeric',
            'tabs.*.products.*.price_with_extra' => 'required|numeric|min:0',
            'tabs.*.products.*.qty' => 'required|numeric|min:0|max:999999',
            'tabs.*.products' => 'required|array|min:1',

            'groups' => 'required|array|min:1',

            'groups.*.total_cost' => 'required|numeric|min:0|max:999999999999',
            'groups.*.total_extra_cost' => 'required|numeric|min:0|max:999999999999',
            'groups.*.cost_after_extra' => 'required|numeric|min:0|max:999999999999',
            'groups.*.sale_invoice' => 'required|numeric|min:0|max:999999999999',
            'groups.*.cost_after_sale' => 'required|numeric|min:0|max:999999999999',
            'groups.*.cost_before_vat' => 'required|numeric|min:0|max:999999999999',
            'groups.*.vat_percent' => 'required|numeric|min:0|max:100',
            'groups.*.vat_cost' => 'required|numeric|min:0|max:999999999999',
            'groups.*.cost_after_vat' => 'required|numeric|min:0|max:999999999999',

            'groups.*.products.*.product_id' => 'required_without:groups.*.products.*.tmp_product_id|nullable|exists:products,id',
            'groups.*.products.*.tmp_product_id' => 'required_without:groups.*.products.*.product_id|nullable|exists:tmp_products,id',
            'groups.*.products.*.unit_id' => 'required|exists:units,id',
            'groups.*.products.*.price' => 'required|numeric|min:0',
            'groups.*.products.*.extra_cost' => 'required|numeric|min:0',
            'groups.*.products.*.qty' => 'required|numeric|min:0|max:999999',
            'groups.*.products' => 'required|array|min:1',

            'costs.*.cost_id' => 'required|exists:costs,id|distinct',
            'costs.*.price' => 'required|numeric|min:0|max:999999999999',
            'costs.*.value_extra' => 'nullable|numeric|min:0|max:999999999999',
            'costs.*.value_discount' => 'nullable|numeric|min:0|max:999999999999',
            'costs.*.vat_percent' => 'nullable|numeric|min:0|max:100',

            'revenue_costs.*.cost_id' => 'required|exists:costs,id|distinct',
            'revenue_costs.*.price' => 'required|numeric|min:0|max:999999999999',
            'revenue_costs.*.value_extra' => 'nullable|numeric|min:0|max:999999999999',
            'revenue_costs.*.value_discount' => 'nullable|numeric|min:0|max:999999999999',
            'revenue_costs.*.vat_percent' => 'nullable|numeric|min:0|max:100',
        ]);
    }
}
