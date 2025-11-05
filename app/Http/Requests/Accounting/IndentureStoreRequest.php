<?php

namespace App\Http\Requests\Accounting;

use App\Http\Requests\BaseRequest;

class IndentureStoreRequest extends BaseRequest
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

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'code' => 'required|unique:indentures,code',
            'name' => 'required|unique:indentures,name',
            'loan_date' => 'required|date_format:d/m/Y',
            'number_loan_date' => 'required|numeric',
            'due_date' => 'required|date_format:d/m/Y',
            'loan_account' => 'required',
            'customer_id' => 'required|exists:customers,id',
            'number_identify' => 'required',
            'monthly_interest_rate' => 'required|numeric',
            'annual_interest_rate' => 'required|numeric'
        ];
    }

    /**
     * @return string[]
     */
    public function messages(): array
    {
        return [
            'code.required' => 'Bắt buộc nhập',
            'code.unique' => 'Đã tồn tại',
            'name.required' => 'Bắt buộc nhập',
            'name.unique' => 'Đã tồn tại',
            'loan_date.required' => 'Bắt buộc nhập',
            'loan_date.date_format' => 'Định dạng bắt buộc (d/m/Y)',
            'number_loan_date.required' => 'Bắt buộc nhập',
            'number_load_date.numeric' => 'Phải là số',
            'due_date.required' => 'Bắt buộc nhập',
            'due_date.date_format' => 'Định dạng bắt buộc (d/m/Y)',
            'loan_account.required' => 'Bắt buộc nhập',
            'customer_id.required' => 'Bắt buộc nhập',
            'customer_id.exists' => 'Không tồn tại',
            'number_identify.required' => 'Bắt buộc nhập',
            'monthly_interest_rate.required' => 'Bắt buộc nhập',
            'monthly_interest_rate.numeric' => 'Phải là số',
            'annual_interest_rate.required' => 'Bắt buộc nhập',
            'annual_interest_rate.numeric' => 'Phải là số'
        ];
    }
}
