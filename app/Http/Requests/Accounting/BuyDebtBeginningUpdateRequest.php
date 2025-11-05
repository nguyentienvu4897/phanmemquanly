<?php

namespace App\Http\Requests\Accounting;

use App\Http\Requests\BaseRequest;
use Illuminate\Foundation\Http\FormRequest;

class BuyDebtBeginningUpdateRequest extends BaseRequest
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
            'code' => 'required|unique:buy_debt_contract_beginnings,code,'.$this->route('id'),
            'sign_date' => 'required',
            'supplier_id' => 'required|exists:customers,id',
        ];
    }

    public function messages()
    {
        return [
            'code.required' => 'Bắt buộc phải nhập',
            'code.unique' => 'Đã tồn tại',
            'sign_date.required' => 'Bắt buộc phải nhập',
            'supplier_id.required' => 'Bắt buộc phải nhập',
            'supplier_id.exists' => 'Không tồn tại',
        ];
    }
}
