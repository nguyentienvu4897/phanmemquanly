<?php

namespace App\Http\Requests\Sale;

use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;

class ServiceAccountingRequestStoreRequest extends BaseRequest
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
        $type = $this->get('type');
        if ($type == 1) {
            return [
                'status' => 'required|in:1,2',
                'items' => 'required_without:revenue_costs|array',
                'items.*.service_export_request_item_id' => 'nullable|exists:service_export_request_items,id', // dùng cho service_contract cũ hiện không dùng nữa
                'revenue_costs' => 'required_without:items|array',
                'revenue_costs.*.contract_costable_id' => 'required',
                'attachments' => 'nullable|array',
                'attachments.*' => 'required|file|mimes:pdf,jpg,jpeg,png,zip,docx,doc|max:30240'
            ];
        } else {
            return [
                'contractable_id' => [
                    'required_if:type,=,2'
                ],
                'contractable_type' => [
                    'required_if:type,=,2'
                ],
                'status' => 'required|in:1,2',
                'costs' => 'required|array',
                'costs.*.contract_costable_id' => 'required',
                'attachments' => 'nullable|array',
                'attachments.*' => 'required|file|mimes:pdf,jpg,jpeg,png,zip,docx,doc|max:30240'
            ];
        }
    }

    public function messages()
    {
        return [
            'service_export_request_id.required_if' => 'Chọn một yêu cầu làm dịch vụ',
            'service_contract_id.required_if' => 'Chọn một hợp đồng',
            'status.numeric' => 'Bắt buộc nhập',
            'items.required' => 'Bắt buộc chọn 1 gói dịch vụ',
            'revenue_costs.required' => 'Bắt buộc chọn dịch vụ sửa chữa',
            'costs.required' => 'Bắt buộc chọn 1 chi phí',
            'attachments.array' => 'Phải là dạng một tệp file',
            'attachments.file' => 'Phải là file',
            'attachments.mimes' => 'Sai định dạng file quy định',
            'attachments.max' => 'Vượt quá giới hạn dung lượng',
        ];
    }
}
