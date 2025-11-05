<?php

namespace App\Http\Requests\Sale\Firm\Quotation;

use App\Http\Requests\BaseRequest;

class RegisterCustomerRequest extends BaseRequest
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
            'note' => 'required'
        ];
    }

    public function messages()
    {
        return [
            'note.required' => 'Bắt buộc phải nhập',
            'note.max' => 'Không được nhập quá 255 ký tự',
        ];
    }
}
