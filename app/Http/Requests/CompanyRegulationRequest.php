<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class CompanyRegulationRequest extends BaseRequest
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
            'work_price' => 'required|integer',
            'work_bond' => 'required|integer',
            'coefficient_price_service' => 'required',
            'coefficient_price_service_outsource' => 'required',
            'per_discount_service' => 'required',
            'per_discount_prod_service' => 'required',
            'company_pay_km' => 'required|integer',
            'pay_value_order' => 'required|integer',
            'department_main_commissions_percent' => 'required',
            'departments_support_commissions_percent' => 'required',
            'limit_export_debt_employee' => 'required|integer',
            'adjust_odd_balance' => 'required|integer',
            'overdue_date_max_customer' => 'required|integer',
            'overdue_date_max_agency' => 'required|integer',
            'overdue_date_max_service' => 'required|integer',
            'minimum_stipulation_effect_contract' => 'required',
            'price_types.*.coefficient' => 'required',
            'product_types.*.coefficient' => 'required',
            'rule_commissions.*.department_main_percent' => 'required|max:100',
            'rule_commissions.*.department_support_percent_1' => 'required|max:100',
            'rule_commissions.*.department_support_percent_2' => 'required|max:100',
            'prepick_contract_types.*.percent' => 'required|min:0',
            'prepick_other_value' => 'required|min:0',
            'interest_rate' => "required|min:0",
            'number_product_custom_declaration' => "required|min:0",
            'interval_customer_care' => [ "required", "array", function ($attribute, $value, $fail) {
                if(count(array_unique(array_diff_assoc(array_column($value, 'month'),array_unique(array_column($value, 'month')))))) {
                    return $fail('Khoảng thời gian không được trùng nhau');
                }
            }]
        ];
    }

    public function withValidator(Validator $validator)
    {

        $validator->after(function ($validator) {
            foreach ($this->input('rule_commissions', []) as $index => $ruleCommission) {
                $total = $ruleCommission['department_main_percent'] + $ruleCommission['department_support_percent_1'] + $ruleCommission['department_support_percent_2'];
                if ($total != 100) {
                    $validator->errors()->add("rule_commissions.$index.department_main_percent", 'Tổng % 3 phòng phải = 100');
                }
            }
        });

    }

    public function messages()
    {
        return [
            'work_price.required' => 'Bắt buộc phải nhập',
            'work_price.integer' => 'Chỉ cho phép nhập số nguyên',
            'work_bond.required' => 'Bắt buộc phải nhập',
            'work_bond.integer' => 'Chỉ cho phép nhập số nguyên',
            'coefficient_price_service.required' => 'Bắt buộc phải nhập',
            'coefficient_price_service.regex' => 'Nhập số nguyên hoặc số thập phân và chỉ lẻ 2 số sau dấu phẩy',
            'coefficient_price_service_outsource.required' => 'Bắt buộc phải nhập',
            'coefficient_price_service_outsource.regex' => 'Nhập số nguyên hoặc số thập phân và chỉ lẻ 2 số sau dấu phẩy',
            'price_types.*.coefficient.required' => 'Bắt buộc phải nhập',
            'product_types.*.coefficient.required' => 'Bắt buộc phải nhập',
        ];
    }
}
