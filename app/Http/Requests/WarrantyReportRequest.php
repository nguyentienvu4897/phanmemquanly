<?php

namespace App\Http\Requests;


/**
 *
 * Class WarrantyReportRequest
 * @package Modules\Api\Http\Requests
 */
class WarrantyReportRequest extends BaseRequest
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
            'warranty_work_id' => 'required|exists:warranty_works,id',
            'attachments' => 'required_if:status,2|array',
            'attachments.*' => 'mimetypes:application/pdf|max:20000',
            'costs' => 'nullable|array',
            'costs.*.cost_id' => 'required|exists:costs,id',
            'costs.*.quantity' => 'required',
            'costs.*.price' => 'required',
            'costs.*.note' => 'required',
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
            'warranty_work_id.required' => 'Bắt buộc phải nhập',
            'recommendation.required' => 'Bắt buộc phải nhập',
            'attachments.required_if' => 'Bạn phải gửi file đính kèm',
            'attachments.*.mimetypes' => 'Chỉ được upload file pdf',
            'costs.*.cost_id.required' => 'Bắt buộc phải nhập',
            'costs.*.quantity.required' => 'Bắt buộc phải nhập',
            'costs.*.price.required' => 'Bắt buộc phải nhập',
            'costs.*.price.note' => 'Bắt buộc phải nhập',
        ];
    }

}
