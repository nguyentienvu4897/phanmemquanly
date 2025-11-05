<?php

namespace App\Http\Requests;


/**
 * Truck API Request
 *
 * Class WarrantyStoreRequest
 * @package Modules\Api\Http\Requests
 * @property-read $products
 */
class WrWarrantyStoreRequest extends BaseRequest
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
            'code' => 'required|unique:wr_service_contracts,code,'.$this->id,
            'warranty_repair_handle_request_id' => 'nullable|exists:warranty_repair_handle_requests,id',
            'warranty_repair_request_id' => 'nullable|exists:warranty_repair_requests,id',
            'customer_id' => 'required|exists:customers,id',
            'customer_name' => 'required',
            'customer_mobile' => 'nullable',
            'customer_address' => 'required',
            // 'customer_contact_id' => 'required',
            'customer_contact_name' => 'required',
            'customer_type' => 'required',
            'status' => 'required|in:1,2',

            // 'company_account_number' => 'required',
            // 'signer_id' => 'required',
            // 'signer_role_id' => 'required',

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

            'product_warrantys.*.services' => 'nullable|array',
            'product_warrantys.*.services.*.cost_name' => 'required',
            'product_warrantys.*.services.*.discount_cost' => 'required',
            'product_warrantys.*.services.*.price' => 'required',
            'product_warrantys.*.services.*.sell_price' => 'required',
            'product_warrantys.*.services.*.total_cost' => 'required',
            'product_warrantys.*.services.*.total_sell_price' => 'required',
            'product_warrantys.*.services.*.quantity' => 'required',

            'costs' => 'nullable|array',
            'costs.*.price' => 'required',
            'costs.*.not_free_price' => 'required',
            'costs.*.repair_price' => 'required',
            'costs.*.total_price' => 'required',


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

        ];
    }

}
