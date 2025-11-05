<?php

namespace App\Http\Requests\Accounting;

use Illuminate\Foundation\Http\FormRequest;

class TypeDeptUpdateRequest extends FormRequest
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
            'name' => 'required|unique:type_depts,name,'.$this->route('id'),
            'status' => 'required|in:0,1'
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Bắt buộc nhập',
            'name.unique' => 'Đã tồn tại',
            'status.required' => 'Bắt buộc nhập',
            'status.in' => 'Không đúng định dạng giá trị'
        ];
    }
}
