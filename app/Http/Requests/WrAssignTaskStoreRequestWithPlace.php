<?php

namespace App\Http\Requests;


use Carbon\Carbon;

/**
 * Truck API Request
 *
 * Class WarrantyStoreRequest
 * @package Modules\Api\Http\Requests
 * @property-read $products
 */
class WrAssignTaskStoreRequestWithPlace extends BaseRequest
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
        $rule = [
            'wr_service_contract_id' => 'nullable|exists:wr_service_contracts,id',
            'assembly_request_id' => 'nullable|exists:assembly_requests,id',
            'assign_other_request_id' => 'nullable|exists:assign_other_requests,id',
            'customer_id' => 'required',
            'customer_contact_name' => 'required',
            'customer_name' => 'required',
            'status' => 'required',
//            'shift_from' => 'required|date_format:H:i',
//            'shift_to' => 'required|date_format:H:i|after:shift_from',
//            'time_to_go' => 'required',
//            'timekeeping_begin_day' => 'required',
            // 'wr_address' => 'required',
            'expected_start_time' => 'required|date_format:Y-m-d',
            'expected_end_time' => 'required|date_format:Y-m-d|after_or_equal:expected_start_time',
            'product_export_requests' => 'required',

            'product_repairs' => 'nullable|array',
            'product_repairs.*.device_error_id' => 'required',
            'product_repairs.*.device_error_name' => 'required',
            'product_repairs.*.type' => 'required',
            'product_repairs.*.product_name' => 'required',
            'product_repairs.*.product_id' => 'required',

            'product_repairs.*.items' => 'nullable|array',
            'product_repairs.*.items.*.product_name' => 'required',
            'product_repairs.*.items.*.product_id' => 'required',
            'product_repairs.*.items.*.unit_name' => 'required',
            'product_repairs.*.items.*.unit_id' => 'required',
            'product_repairs.*.items.*.qty' => 'required',

            'product_repairs.*.services' => 'nullable|array',
            'product_repairs.*.services.*.cost_name' => 'required',
            'product_repairs.*.services.*.qty' => 'required',


            'product_warrantys' => 'nullable|array',
            'product_warrantys.*.device_error_id' => 'required',
            'product_warrantys.*.device_error_name' => 'required',
            'product_warrantys.*.type' => 'required',
            'product_warrantys.*.product_name' => 'required',
            'product_warrantys.*.product_id' => 'required',

            'product_warrantys.*.items' => 'nullable|array',
            'product_warrantys.*.items.*.product_name' => 'required',
            'product_warrantys.*.items.*.product_id' => 'required',
            'product_warrantys.*.items.*.unit_name' => 'required',
            'product_warrantys.*.items.*.unit_id' => 'required',
            'product_warrantys.*.items.*.qty' => 'required',

            'product_warrantys.*.services' => 'nullable|array',
            'product_warrantys.*.services.*.cost_name' => 'required',
            'product_warrantys.*.services.*.qty' => 'required',

            'extend_products' => 'nullable|array',
            'extend_products.*.product_id' => 'required',
            'extend_products.*.product_name' => 'required',
            'extend_products.*.type' => 'required',

            'extend_products.*.services.*.level_id' => 'required',
            'extend_products.*.services.*.level_name' => 'required',
            'extend_products.*.services.*.service_id' => 'required',
            'extend_products.*.services.*.service_name' => 'required',
            'extend_products.*.services.*.qty' => 'required',

            'extend_products.*.services.*.products.*.product_id' => 'required',
            'extend_products.*.services.*.products.*.unit_id' => 'required',
            'extend_products.*.services.*.products.*.qty' => 'required',

            'costs' => 'nullable|array',
            'costs.*.cost_name' => 'required',
            'costs.*.cost_id' => 'required',
            'costs.*.total_price' => 'required',

            'merchandises' => 'nullable|array',
            'merchandises.*.product_id' => 'required|exists:products,id',
            'merchandises.*.qty' => 'required',

            'work_p12' => 'nullable|array',
            'work_p12.*.employee_id' => 'required',
            'work_p12.*.road_id' => 'required',
            'work_p12.*.transport_type_id' => 'required',
            'work_p12.*.rate_effort' => 'required',

            'work_p3' => 'nullable|array',
            'work_p3.*.work_name' => 'required',
            'work_p3.*.rate_effort' => 'required',

//            'places' => 'required|array',
//
//            'executors' => 'required|array',
//            'executors.*.employee_id' => 'required',
//            'executors.*.rate_effort' => 'required|numeric|min:0|not_in:0',
//            'executors.*.bill_do_first' => 'nullable|exists:wr_assign_tasks,id',
        ];

        return $rule;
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
