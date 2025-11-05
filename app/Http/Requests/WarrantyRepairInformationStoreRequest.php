<?php

namespace App\Http\Requests;

use App\Model\Common\Serial;

/**
 * Truck API Request
 *
 * Class WarrantyStoreRequest
 * @package Modules\Api\Http\Requests
 * @property-read $products
 */
class WarrantyRepairInformationStoreRequest extends BaseRequest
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
            'warranty_repair_handle_request_id' => 'required|exists:warranty_repair_handle_requests,id',
            'warranty_repair_request_id' => 'required|exists:warranty_repair_requests,id',
            'customer_id' => 'required|exists:customers,id',
            'customer_name' => 'required',
            'customer_mobile' => 'nullable',
            'customer_address' => 'required',
            // 'customer_contact_id' => 'required',
            'customer_contact_name' => 'required',
            // 'customer_type' => 'required',
            'quotation_term' => 'required',
            'footer' => 'required',
            'status' => 'required|in:1,2',

            'product_repairs' => 'nullable|array',
            'product_repairs.*.device_error_id' => 'required',
            'product_repairs.*.device_error_name' => 'required',
            'product_repairs.*.type' => 'required',
            'product_repairs.*.product_name' => 'required',
            'product_repairs.*.product_id' => 'required',
            'product_repairs.*.discount_cost' => 'required',
            'product_repairs.*.engineering_work' => 'required',
            'product_repairs.*.sell_engineering_work' => 'required',
            'product_repairs.*.total_cost' => 'required',
            'product_repairs.*.total_sell_engineering_work' => 'required',
            'product_repairs.*.engineering_work_qty' => 'required',

            'product_repairs.*.products' => 'nullable|array',
            'product_repairs.*.products.*.product_name' => 'required',
            'product_repairs.*.products.*.product_id' => 'required',
            'product_repairs.*.products.*.unit_name' => 'required',
            'product_repairs.*.products.*.unit_id' => 'required',
            'product_repairs.*.products.*.discount_cost' => 'required',
            'product_repairs.*.products.*.price' => 'required',
            'product_repairs.*.products.*.sell_price' => 'required',
            'product_repairs.*.products.*.total_cost' => 'required',
            'product_repairs.*.products.*.total_sell_price' => 'required',
            'product_repairs.*.products.*.quantity' => 'required',

            'product_repairs.*.items' => 'nullable|array',
            'product_repairs.*.items.*.cost_id' => 'required',
            'product_repairs.*.items.*.cost_name' => 'required',
            'product_repairs.*.items.*.discount_cost' => 'required',
            'product_repairs.*.items.*.price' => 'required',
            'product_repairs.*.items.*.sell_price' => 'required',
            'product_repairs.*.items.*.total_cost' => 'required',
            'product_repairs.*.items.*.total_sell_price' => 'required',
            'product_repairs.*.items.*.quantity' => 'required',


            'product_warrantys' => 'nullable|array',
            'product_warrantys.*.device_error_id' => 'required',
            'product_warrantys.*.device_error_name' => 'required',
            'product_warrantys.*.type' => 'required',
            'product_warrantys.*.product_name' => 'required',
            'product_warrantys.*.product_id' => 'required',
            'product_warrantys.*.discount_cost' => 'required',
            'product_warrantys.*.engineering_work' => 'required',
            'product_warrantys.*.sell_engineering_work' => 'required',
            'product_warrantys.*.total_cost' => 'required',
            'product_warrantys.*.total_sell_engineering_work' => 'required',
            'product_warrantys.*.engineering_work_qty' => 'required',

            'product_warrantys.*.products' => 'nullable|array',
            'product_warrantys.*.products.*.product_name' => 'required',
            'product_warrantys.*.products.*.product_id' => 'required',
            'product_warrantys.*.products.*.unit_name' => 'required',
            'product_warrantys.*.products.*.unit_id' => 'required',
            'product_warrantys.*.products.*.discount_cost' => 'required',
            'product_warrantys.*.products.*.price' => 'required',
            'product_warrantys.*.products.*.sell_price' => 'required',
            'product_warrantys.*.products.*.total_cost' => 'required',
            'product_warrantys.*.products.*.total_sell_price' => 'required',
            'product_warrantys.*.products.*.quantity' => 'required',

            'product_warrantys.*.items' => 'nullable|array',
            'product_warrantys.*.items.*.cost_id' => 'required',
            'product_warrantys.*.items.*.cost_name' => 'required',
            'product_warrantys.*.items.*.discount_cost' => 'required',
            'product_warrantys.*.items.*.price' => 'required',
            'product_warrantys.*.items.*.sell_price' => 'required',
            'product_warrantys.*.items.*.total_cost' => 'required',
            'product_warrantys.*.items.*.total_sell_price' => 'required',
            'product_warrantys.*.items.*.quantity' => 'required',

            'extend_products' => 'nullable|array',
            'extend_products.*.product_id' => 'required',
            'extend_products.*.product_name' => 'required',
            'extend_products.*.type' => 'required',
            'extend_products.*.serial' => 'required',
            'extend_products.*.serial_id' => 'nullable|exists:serials,id',

            'extend_products.*.services.*.level_id' => 'required',
            'extend_products.*.services.*.service_id' => 'required',
            'extend_products.*.services.*.service_name' => 'required',
            'extend_products.*.services.*.level_name' => 'required',
            'extend_products.*.services.*.quantity' => 'required',
            'extend_products.*.services.*.price' => 'required',
            'extend_products.*.services.*.total_sell_price' => 'required',
            'extend_products.*.services.*.total_price' => 'required_if:extend_products.*.services.*.quantity,!=,0',
            'extend_products.*.services.*.discount_cost' => 'required_if:extend_products.*.services.*.quantity,!=,0',

            'extend_products.*.services.*.products.*.product_id' => 'required',
            'extend_products.*.services.*.products.*.unit_id' => 'required',
            'extend_products.*.services.*.products.*.qty' => 'required',
            'extend_products.*.services.*.products.*.discount_cost' => 'required',
            'extend_products.*.services.*.products.*.price' => 'required',
            'extend_products.*.services.*.products.*.total_price' => 'required',

            'costs' => 'nullable|array',
            'costs.*.price' => 'required',
            'costs.*.not_free_price' => 'required',
            'costs.*.repair_price' => 'required',
            'costs.*.total_price' => 'required',

        ];

        $extend_products = $this->extend_products;
        $serials = array_map(function ($product) {
            return [
                'product_id'=>$product['product_id'],
                'serial_id' => $product['serial_id'],
                'serial' => $product['serial'],
                'type' => $product['type'],
            ];
        }, $extend_products ?? []);

        if (!empty($serials)) {
            foreach ($extend_products as $index => $product) {
                $exist = array_filter($serials, function($item) use ($product) {
                    return $item['product_id'] == $product['product_id'] && $item['type'] == $product['type'] && $item['serial'] == $product['serial'] && $item['serial_id'] == $product['serial_id'];
                });
                if (count($exist) > 1) {
                    $rules['extend_products.'.$index.'.serial']  = [
                        'required',
                        function ($attribute, $value, $fail) {
                            $fail('Bị trùng serial thiết bị');
                        }
                    ];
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
            'extend_products.*.serial.boolean' => 'Bị trùng serial thiết bị',
        ];
    }

}
