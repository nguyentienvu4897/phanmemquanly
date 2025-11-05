<?php

namespace App\Http\Requests\Common;
use App\BaseModel;
use App\BaseProduct;
use App\Http\Requests\BaseRequest;

/**
 * Class VehicleLifeRequest
 */

class RegulationRequest extends BaseRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $product_types = array_keys(BaseProduct::PRODUCT_TYPES);
        $product_types = implode(',', $product_types);

        $employee_bonus_contract_percent_request = $this->get('employee_bonus_contract_percent');
        $part_bonus_contract_percent_request = $this->get('part_bonus_contract_percent');
        $department_bonus_contract_percent_request = $this->get('department_bonus_contract_percent');

        return [
            'condition_type' => 'required',
            'condition_sale_type' => 'required',
            'condition_compare_operator' => 'required',
            'condition_compare_type' => 'required',
            'condition_compare_value_start' => 'required',
            'condition_compare_value_end' => 'required|gt:condition_compare_value_start',
            'month_percent' => 'required',
            'month_type' => 'required',
            'after_commission_percent' => 'required',
            'after_commission_type' => 'required|',
            'department_percent' => 'required',
            'part_percent' => 'nullable|numeric|min:0',
            'employee_percent' => 'nullable|numeric|min:0',
            'department_support_percent' => 'nullable|numeric|min:0',

            'employee_bonus_contract_percent' => [
                'nullable',
                'numeric',
                'min:0',
                function ($attribute, $value, $fail) use ($employee_bonus_contract_percent_request, $part_bonus_contract_percent_request, $department_bonus_contract_percent_request) {
                    if($employee_bonus_contract_percent_request + $part_bonus_contract_percent_request + $department_bonus_contract_percent_request != 100) {
                        return $fail('Tổng phần trăm thực hiện hợp đồng phải bằng 100%');
                    }
                }
            ],
            'part_bonus_contract_percent' => [
                'nullable',
                'numeric',
                'min:0',
                function ($attribute, $value, $fail) use ($employee_bonus_contract_percent_request, $part_bonus_contract_percent_request, $department_bonus_contract_percent_request) {
                    if($employee_bonus_contract_percent_request + $part_bonus_contract_percent_request + $department_bonus_contract_percent_request != 100) {
                        return $fail('Tổng phần trăm thực hiện hợp đồng phải bằng 100%');
                    }
                }
            ],
            'department_bonus_contract_percent' => [
                'required',
                'numeric',
                'min:0',
                function ($attribute, $value, $fail) use ($employee_bonus_contract_percent_request, $part_bonus_contract_percent_request, $department_bonus_contract_percent_request) {
                    if($employee_bonus_contract_percent_request + $part_bonus_contract_percent_request + $department_bonus_contract_percent_request != 100) {
                        return $fail('Tổng phần trăm thực hiện hợp đồng phải bằng 100%');
                    }
                }
            ],
            // 'product_types' => 'nullable|array',
            // 'product_types.*' => "in:$product_types"
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'condition_compare_value_start.required' => 'Bắt buộc phải nhập',
            'condition_compare_value_end.required' => 'Bắt buộc phải nhập',
            'month_percent.required' => 'Bắt buộc phải nhập',
            'after_commission_percent.required' => 'Bắt buộc phải nhập',
            'condition_compare_value_end.gt' => 'Giá trị không hợp lệ',
        ];
    }

}
