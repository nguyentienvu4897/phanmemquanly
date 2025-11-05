<?php

namespace App\Http\Requests;


/**
 * Truck API Request
 *
 * Class WarrantyWorkUpdateRequest
 * @package Modules\Api\Http\Requests
 * @property-read $employee_ids
 */
class WarrantyWorkUpdateRequest extends BaseRequest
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
            'request_time' => 'required',
            'employee_ids' => 'required|array|min:1',
            'employee_ids.*' => 'required|exists:employees,id'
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
            'request_time.required' => 'Bắt buộc phải nhập',
            'employee_ids.required' => 'Yêu cầu phải có ít nhất 1 nhân viên',
            'employee_ids.array' => 'Không hợp lệ',
            'employee_ids.min' => 'Yêu cầu phải có ít nhất 1 nhân viên'
        ];
    }

}
