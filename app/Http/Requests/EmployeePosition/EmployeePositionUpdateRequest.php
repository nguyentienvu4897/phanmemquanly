<?php

namespace App\Http\Requests\EmployeePosition;
use App\Http\Requests\BaseRequest;

/**
 * Class EmployeePositionCreateRequest
 * @package App\Http\Requests\EmployeePosition
 *
 * @property-read string $name
 */

class EmployeePositionUpdateRequest extends BaseRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|max:255|unique:employee_positions,name,'. $this->route('id')
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Tên chức vụ bắt buộc phải nhập',
            'name.unique' => 'Tên chức vụ đã tồn tại trên hệ thống',
            'name.max' => 'Tên chức vụ chỉ nhập tối đa 255 ký tự',
        ];
    }

}
