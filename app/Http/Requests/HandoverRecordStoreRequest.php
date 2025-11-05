<?php

namespace App\Http\Requests;


/**
 * Truck API Request
 *
 * Class HandoverRecordStoreRequest
 * @package Modules\Api\Http\Requests
 * @property-read $warehouse_exports_ids
 * @property-read $attachments
 * @property-read $products
 */
class HandoverRecordStoreRequest extends BaseRequest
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
            'status' => 'required|in:1,2',
            'approver_id' => 'required|exists:employees,id',
            'start_warranty_date' => 'nullable|date_format:d/m/Y',

            'warehouse_exports_ids' => 'required|array|min:1',
            'warehouse_exports_ids.*' => 'required|exists:warehouse_exports,id',

            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|numeric|min:0|max:999999999999|not_in:0',
            'attachments' => 'required_if:status,2|array',
            'attachments.*' => 'mimetypes:application/pdf|max:20000'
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
            'status.required' => 'Bắt buộc phải nhập',
            'approver_id.required' => 'Bắt buộc phải nhập',
            'approver_id.exists' => 'Không tồn tại',
            'start_warranty_date.date_format' => 'Định dạng ngày không đúng',

            'warehouse_exports_ids.required' => 'Phải chọn phiếu xuất kho',
            'warehouse_exports_ids.*.required' => 'Phiếu xuất kho không tồn tại',

            'attachments.required_if' => 'Bạn phải gửi file đính kèm',
            'attachments.*.mimetypes' => 'Chỉ được upload file pdf',

            'products.required' => 'Yêu cầu phải có ít nhất 1 sản phẩm',
            'products.array' => 'Không hợp lệ',
            'products.min' => 'Yêu cầu phải có ít nhất 1 sản phẩm',
            'products.*.quantity.min' => 'Số lượng không hợp lệ',
            'products.*.quantity.max' => 'Số lượng không hợp lệ',
            'products.*.quantity.not_in' => 'Số lượng không hợp lệ',
            'products.*.quantity.numeric' => 'Số lượng không hợp lệ',
        ];
    }

}
