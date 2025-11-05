<?php

namespace App\Http\Requests\Accounting;
use App\Http\Requests\BaseRequest;

class AccountBankStoreRequest extends BaseRequest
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
            'account_number' => 'required|unique:company_accounts',
            'account_name' => 'required',
            'bank_id' => 'required',
            'bank_branch_id' => 'required',
            'currency_id' => 'required'
        ];
    }

    public function messages()
    {
        return [
            'account_number.unique' => 'Tên tài khoản đã tồn tại',
            'account_number.required' => 'Bắt buộc phải nhập',
            'account_name.required' => 'Bắt buộc phải nhập',
            'bank_id.required' => 'Bắt buộc phải nhập',
            'bank_branch_id.required' => 'Bắt buộc phải nhập',
            'currency_id.required'
        ];
    }
}
