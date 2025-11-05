<?php

namespace App\Http\Requests\RuleContractAnnex;

use App\Http\Requests\BaseRequest;

class RuleContractAnnexStoreRequest extends BaseRequest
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
            'code' => 'required|unique:contracts',
            'quotation_id' => 'required|exists:quotations,id',
            'parent_contract_id' => 'required|exists:contracts,id',
            'approver_id' => 'required|exists:employees,id',
            'approver_role_id' => 'required|exists:roles,id',
            'contract_type' => 'required',
            'template' => 'required',
            'credit_limit' => 'nullable|numeric|min:0|max:999999999999',
            'payment_method' => 'required|in:1,2,3,4',
            'payment_method_content' => 'nullable',
            'payment_slow_limit' => 'required_if:customer_type,==,2',
            'status' => 'required|in:2,3',
            'products.*.adjusted_price' => 'required|numeric|min:1|max:999999999999',
            'total_products_additional_count' => 'nullable|numeric|min:0|max:999999999999',
            'total_products_additional_amount' => 'nullable|numeric|min:0|max:999999999999',
            'total_products_adjust_increase_count' => 'nullable|numeric|min:0|max:999999999999',
            'total_products_adjust_increase_amount' => 'nullable|numeric|min:0|max:999999999999',
            'total_products_adjust_reduce_count' => 'nullable|numeric|min:0|max:999999999999',
            'total_products_adjust_reduce_amount' => 'nullable|numeric',
        ];
    }

    /**
     * @return string[]
     */
    public function messages()
    {
        return [
            'quotation_id.required' => 'Bắt buộc phải nhập',
            'quotation_id.exists' => 'Không tồn tại',
            'parent_contract_id.required' => 'Bắt buộc phải nhập',
            'parent_contract_id.exists' => 'Không tồn tại',
            'approver_id.required' => 'Bắt buộc phải nhập',
            'approver_role_id.required' => 'Bắt buộc phải chọn',
            'approver_role_id.exists' => 'Không tồn tại',
            'template.required' => 'Bắt buộc phải nhập',
            'contract_type.required' => 'Bắt buộc phải chọn',
            'customer_deputy_id.required' => 'Bắt buộc phải chọn',
            'payment_method.required' => 'Bắt buộc phải chọn',
            'payment_slow_limit.required_if' => 'Bắt buộc phải chọn',
            'products.*.adjusted_price.required' => 'Bắt buộc phải nhập',
            'products.*.adjusted_price.min' => 'Bắt buộc phải nhập',
        ];
    }
}
