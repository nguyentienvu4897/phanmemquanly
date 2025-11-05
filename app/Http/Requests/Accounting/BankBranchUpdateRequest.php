<?php

namespace App\Http\Requests\Accounting;
use App\Http\Requests\BaseRequest;

class BankBranchUpdateRequest extends BaseRequest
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
            'name' => 'required',
            'province_id' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Bắt buộc phải nhập',
            'province_id.required' => 'Bắt buộc phải nhập',
        ];
    }
}
