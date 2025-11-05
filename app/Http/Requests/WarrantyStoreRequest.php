<?php

namespace App\Http\Requests;


/**
 * Truck API Request
 *
 * Class WarrantyStoreRequest
 * @package Modules\Api\Http\Requests
 * @property-read $products
 */
class WarrantyStoreRequest extends BaseRequest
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
            'customer_id' => 'required|exists:customers,id',
            'customer_name' => 'nullable',
            'customer_mobile' => 'required',
            'customer_address' => 'required',
            'description' => 'nullable',
            'note' => 'nullable',

            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.model_name' => 'nullable',
            'products.*.contract_code' => 'nullable',
            'products.*.product_export_code' => 'nullable',
            'products.*.product_export_date' => 'nullable',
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
            'customer_id.required' => 'Vui lòng chọn khách hàng',
            'customer_mobile.required' => 'Bắt buộc phải nhập',
            'customer_address.required' => 'Bắt buộc phải nhập',

            'products.required' => 'Yêu cầu phải có ít nhất 1 sản phẩm',
            'products.array' => 'Không hợp lệ',
            'products.min' => 'Yêu cầu phải có ít nhất 1 sản phẩm'
        ];
    }

}
