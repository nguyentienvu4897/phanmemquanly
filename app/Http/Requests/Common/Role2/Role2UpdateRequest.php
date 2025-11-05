<?php

namespace App\Http\Requests\Common\Role2;
use App\Http\Requests\BaseRequest;

class Role2UpdateRequest extends BaseRequest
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
            'name' => 'required|unique:roles2,name,'.$this->route('id'),
            'code' => 'required|unique:roles2,code,'.$this->route('id'),
        ];
    }

    public function messages()
    {
        return [
            'name.unique' => 'Tên chức vụ đã tồn tại',
            'name.required' => 'Bắt buộc phải nhập',
            'code.unique' => 'Mã chức vụ đã tồn tại',
            'code.required' => 'Bắt buộc phải nhập',
        ];
    }
}
