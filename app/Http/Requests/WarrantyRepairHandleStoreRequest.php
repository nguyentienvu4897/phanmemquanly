<?php

namespace App\Http\Requests;


/**
 * Truck API Request
 *
 * Class WarrantyStoreRequest
 * @package Modules\Api\Http\Requests
 * @property-read $products
 */
class WarrantyRepairHandleStoreRequest extends BaseRequest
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
        $rules = [
            'warranty_repair_request_id' => 'required|exists:warranty_repair_requests,id',
            'customer_id' => 'required|exists:customers,id',
            'customer_name' => 'required',
            'customer_mobile' => 'nullable',
            'customer_address' => 'required',
            'customer_contact_name' => 'required',
            'status' => 'required|in:1,2',

            'products' => 'required|array|min:1',
            'products.*.product_id' => 'nullable|exists:products,id',
            'products.*.product_name' => 'required',
            'products.*.device_error_id' => 'required|array',
            'products.*.action_id' => 'required',
            'products.*.note' => 'required_if:products.*.action_id,1',
        ];

        $products = $this->get('products');
        $serials = array_map(function ($product) {
            if (isset($product['serial'])) {
                return [
                    'product_id'=>$product['product_id'],
                    'serial' => $product['serial'],
                    'type' => $product['type'],
                    'product_no_sale_name' => $product['product_no_sale_name'],
                    'device_error_id' => @$product['device_error_id']
                ];
            }
        }, $products);
        foreach ($products as $index => $product) {
            if (isset($product['serial'])) {
                $product_duplicates = array_filter($serials, function ($s) use ($product) {
                    if (isset($s) && @$s['device_error_id']) {
                        foreach ($s['device_error_id'] as $serial_error_id) {
                            if (@$product['device_error_id']) {
                            foreach ($product['device_error_id'] as $product_error_id) {
                                return $s['product_id'] == $product['product_id'] && $s['serial'] == $product['serial'] && $s['type'] == $product['type'] && $s['product_no_sale_name'] == $product['product_no_sale_name'] && $serial_error_id == $product_error_id;
                            }
                        }
                    }
                    }
                });
                if (count($product_duplicates) > 1) {
                    $rules['products.'.$index.'.device_error_id']  = 'required|array|boolean';
                }
            }
        }

        return $rules;
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'customer_id.required' => 'Bắt buộc phải nhập',
            'customer_name.required' => 'Bắt buộc phải nhập',
            'customer_address.required' => 'Bắt buộc phải nhập',
            'customer_contact_name.required' => 'Bắt buộc phải nhập',

            'products.required' => 'Yêu cầu phải có ít nhất 1 sản phẩm',
            'products.array' => 'Không hợp lệ',
            'products.min' => 'Yêu cầu phải có ít nhất 1 sản phẩm',
            'products.*.product_name.required' => 'Bắt buộc phải nhập',
            'products.*.device_error_id.boolean' => 'Hàng hóa giống nhau nhưng đang bị trùng lỗi'
        ];
    }

}
