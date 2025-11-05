<?php

namespace App\Http\Requests\Major;
use App\Http\Requests\BaseRequest;

/**
 * Class MajorCreateRequest
 * @package App\Http\Requests\Major
 *
 * @property-read string $name
 * @property-read string $description
 */

class MajorCreateRequest extends BaseRequest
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
            'name' => 'required|max:255|unique:majors,name',
            'description' => 'nullable'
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
            'name.required' => 'Tên chuyên ngành bắt buộc phải nhập',
            'name.unique' => 'Tên chuyên ngành đã tồn tại trên hệ thống',
            'name.max' => 'Tên chuyên ngành chỉ nhập tối đa 255 ký tự',
        ];
    }

}
