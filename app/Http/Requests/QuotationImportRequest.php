<?php

namespace App\Http\Requests;


/**
 * Truck API Request
 *
 * Class WarrantyStoreRequest
 * @package Modules\Api\Http\Requests
 * @property-read $products
 */
class QuotationImportRequest extends BaseRequest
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
            'quotation_file' => 'required|mimes:xlsx,xls',
            'delivery_cost_summary_id' => 'required|exists:delivery_cost_summaries,id',
            'supplier_id' => 'required|exists:customers,id'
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
            'quotation_file.required' => 'Vui lòng tải lên file báo giá của NCC',
            'delivery_quotation_id.required' => 'Bắt buộc phải nhập',
            'supplier_id.required' => 'Bạn phải chọn 1 nhà cung cấp'
        ];
    }

}
