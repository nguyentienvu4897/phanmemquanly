<?php

namespace App\Http\Requests;


/**
 * Class WarrantyPaymentRequestRequest
 * @package App\Http\Requests
 * @property-read $warranty_report_approved_ids
 */
class WarrantyPaymentRequestApproveRequest extends BaseRequest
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
            'status' => 'required|in:3,4',
            // 'warranty_report_approved_ids' => 'required_if:status,3|array|min:1',
            // 'warranty_report_approved_ids.*' => 'exists:warranty_reports,id',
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
            'warranty_report_approved_ids.required_if' => 'Vui lòng chọn ít nhất một biên bản để duyệt',
            'warranty_report_approved_ids.array' => 'Không hợp lệ',
            'warranty_report_approved_ids.min' => 'Yêu cầu phải có ít nhất 1 biên bản'
        ];
    }

}
