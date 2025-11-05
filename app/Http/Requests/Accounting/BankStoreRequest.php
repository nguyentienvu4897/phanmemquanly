<?php

namespace App\Http\Requests\Accounting;
use App\Http\Requests\BaseRequest;

class BankStoreRequest extends BaseRequest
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
            'code' => 'required',
            'name' => 'required',
            'international_business_name' => 'required',
            'business_address' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'code.required' => 'Bắt buộc phải nhập',
            'name.required' => 'Bắt buộc phải nhập',
            'international_business_name.required' => 'Bắt buộc phải nhập',
            'business_address.required' => 'Bắt buộc phải nhập',
        ];
    }
}
