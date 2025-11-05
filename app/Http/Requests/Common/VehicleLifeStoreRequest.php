<?php

namespace App\Http\Requests\Common;
use App\Http\Requests\BaseRequest;

/**
 * Class VehicleLifeRequest
 */

class VehicleLifeStoreRequest extends BaseRequest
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
            'name' => 'required|max:90|unique:vehicle_life,name'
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
            'name.required' => 'Bắt buộc phải nhập',
            'name.max' => 'Không quá 90 ký tự',
            'name.unique' => 'Đã tồn tại',
        ];
    }

}
