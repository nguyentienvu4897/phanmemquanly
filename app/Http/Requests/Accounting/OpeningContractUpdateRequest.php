<?php

namespace App\Http\Requests\Accounting;

use App\Http\Requests\BaseRequest;
use Illuminate\Foundation\Http\FormRequest;

class OpeningContractUpdateRequest extends BaseRequest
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
            'code' => 'required|unique:opening_contracts,code,'.$this->route('id'),
            'sign_day' => 'required',
            'customer_id' => 'required|exists:customers,id',
        ];
    }

    public function messages()
    {
        return [
            'code.required' => 'Bắt buộc phải nhập',
            'code.unique' => 'Đã tồn tại',
            'sign_day.required' => 'Bắt buộc phải nhập',
            'customer_id.required' => 'Bắt buộc phải nhập',
            'customer_id.exists' => 'Không tồn tại',
        ];
    }
}
