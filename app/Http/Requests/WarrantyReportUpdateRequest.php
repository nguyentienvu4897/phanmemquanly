<?php

namespace App\Http\Requests;


/**
 *
 * Class WarrantyReportUpdateRequest
 * @package Modules\Api\Http\Requests
 */
class WarrantyReportUpdateRequest extends BaseRequest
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
            'attachments' => 'nullable|array',
            'attachments.*' => 'mimetypes:application/pdf|max:20000',
            'attachments_delete' => 'nullable|array',
            'attachments_delete.*' => 'exists:files,id',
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
            'recommendation.required' => 'Bắt buộc phải nhập',
            'attachments.*.mimetypes' => 'Chỉ được upload file pdf',
            'costs.*.cost_id.required' => 'Bắt buộc phải nhập',
            'costs.*.quantity.required' => 'Bắt buộc phải nhập',
            'costs.*.price.required' => 'Bắt buộc phải nhập',
            'costs.*.price.note' => 'Bắt buộc phải nhập',
        ];
    }

}
