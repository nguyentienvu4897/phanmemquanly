<?php

namespace App\Http\Requests\Common\WorkingPosition;
use App\Http\Requests\BaseRequest;

class PositionUpdateRequest extends BaseRequest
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
            'name' => 'required|unique:working_positions,name,'.$this->route('id'),
            'code' => 'required|unique:working_positions,code,'.$this->route('id'),
        ];
    }

    public function messages()
    {
        return [
            'name.unique' => 'Tên vị trí đã tồn tại',
            'name.required' => 'Bắt buộc phải nhập',
            'code.unique' => 'Mã vị trí đã tồn tại',
            'code.required' => 'Bắt buộc phải nhập',
        ];
    }
}
