<?php

namespace App\Http\Requests;


use App\Model\Common\Serial;
use App\Product;

/**
 * Truck API Request
 *
 * Class WarrantyStoreRequest
 * @package Modules\Api\Http\Requests
 * @property-read $products
 */
class WarrantyRepairStoreRequest extends BaseRequest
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
        $rules =  [
            'customer_id' => 'required|exists:customers,id',
            'customer_name' => 'required',
            'customer_mobile' => 'nullable',
            'customer_address' => 'required',
            'customer_contact_name' => 'required',
            'delivery_place' => 'required',
            'note' => 'required',
            'department_reception_id' => 'required|exists:departments,id',

            'description' => 'nullable',

            'products' => 'required|array|min:1',
            'products.*.product_id' => 'nullable|exists:products,id',
            'products.*.product_name' => 'required',
            'products.*.request_description' => 'required',
            'products.*.brand_id' => 'required_without_all:products.*.product_no_sale_name,',
            'products.*.serial_id' => 'nullable|exists:serials,id',
        ];
        $products = $this->get('products') ?? [];
        if (isset($products) && is_array($products)) {
            $serial_ids = array_map(function ($product) {
                if (isset($product['serial_id'])) {
                    return [
                        'serial_id' => $product['serial_id'],
                        'type' => $product['type'],
                    ];
                }
            }, $products);

            foreach ($products as $index => $product) {
                if (isset($product['serial_id'])) {
                    $product_duplicates = array_filter($serial_ids, function ($s) use ($product) {
                        if (isset($s)) {
                            return $s['serial_id'] == $product['serial_id'] && $s['type'] == $product['type'];
                        }
                    });
                    if (count($product_duplicates) > 1) {
                        $rules['products.'.$index.'.serial_id']  = 'nullable|exists:serials,id|boolean';
                    }
                } else {
                    $rules['products.'.$index.'.serial'] = 'required';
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
            'products.*.request_description.required' => 'Bắt buộc phải nhập',
            'products.*.serial_id.boolean' => 'Bị trùng serial thiết bị',
        ];
    }

}
