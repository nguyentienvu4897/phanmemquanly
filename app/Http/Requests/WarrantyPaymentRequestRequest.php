<?php

namespace App\Http\Requests;


/**
 * Class WarrantyPaymentRequestRequest
 * @package App\Http\Requests
 * @property-read $warranty_report_ids
 */
class WarrantyPaymentRequestRequest extends BaseRequest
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
            'employee_request_id' => 'required|exists:employees,id',
            'warranty_report_ids' => 'required|array|min:1',
            'type' => 'required',
            'type_payment' => 'required',
            'type_money_id' => 'required',
            'exchange_rate' => 'required',
            'reason' => 'required',
            'warranty_report_ids.*' => 'required|exists:warranty_reports,id',
            'status' => 'required|in:1,2',
            'costs' => 'nullable|array',
            'costs.*.cost_id' => 'required|exists:costs,id',
            'costs.*.quantity' => 'required',
            'costs.*.price' => 'required',
            'costs.*.note' => 'required',
            'costs.*.attachments' => 'required',
            'attachments' => 'nullable|array',
            'attachments.*' => 'mimetypes:application/pdf|max:20000',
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
            'employee_request_id.required' => 'Vui lòng chọn nhân viên bảo hành',
            'warranty_report_ids.required' => 'Yêu cầu phải có ít nhất 1 biên bản',
            'warranty_report_ids.array' => 'Không hợp lệ',
            'warranty_report_ids.min' => 'Yêu cầu phải có ít nhất 1 biên bản',
            'costs.*.cost_id.required' => 'Bắt buộc phải nhập',
            'costs.*.quantity.required' => 'Bắt buộc phải nhập',
            'costs.*.price.required' => 'Bắt buộc phải nhập',
            'costs.*.price.note' => 'Bắt buộc phải nhập',
            'costs.*.attachments' => 'Bắt buộc phải nhập',
            'attachments.required_if' => 'Bạn phải gửi file đính kèm',
            'attachments.*.mimetypes' => 'Chỉ được upload file pdf',
            'type.required' => 'Bắt buộc phải nhập',
            'type_payment.required' => 'Bắt buộc phải nhập',
            'type_money_id.required' => 'Bắt buộc phải nhập',
            'exchange_rate.required' => 'Bắt buộc phải nhập',
            'reason.required' => 'Bắt buộc phải nhập',
        ];
    }

}
