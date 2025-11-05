<?php

namespace App\Http\Requests;

class LevelUpdateRequest extends BaseRequest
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
            'name' => 'required|unique:levels,name,'.$this->route('id'),
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Bắt buộc phải nhập',
            'name.unique' => 'Đã tồn tại',
        ];
    }
}
