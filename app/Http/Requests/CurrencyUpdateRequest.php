<?php

namespace App\Http\Requests;

class CurrencyUpdateRequest extends BaseRequest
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
            'code' => 'required|unique:currencies,code,'.$this->route('id'),
            'name' => 'required',
            'exchange_rate' => 'required|numeric',
        ];
    }

    public function messages()
    {
        return [
            'code.required' => 'Bắt buộc phải nhập',
            'code.unique' => 'Đã tồn tại',
            'name.required' => 'Bắt buộc phải nhập',
            'exchange_rate.required' => 'Bắt buộc phải nhập',
        ];
    }
}
