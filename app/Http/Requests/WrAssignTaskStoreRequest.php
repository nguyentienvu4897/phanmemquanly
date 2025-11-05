<?php

namespace App\Http\Requests;


/**
 * Truck API Request
 *
 * Class WarrantyStoreRequest
 * @package Modules\Api\Http\Requests
 * @property-read $products
 */
class WrAssignTaskStoreRequest extends BaseRequest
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
            'wr_service_contract_id' => 'nullable|exists:wr_service_contracts,id',
            'assembly_request_id' => 'nullable|exists:assembly_requests,id',
            'assign_other_request_id' => 'nullable|exists:assign_other_requests,id',
            'customer_id' => 'required',
            'customer_contact_name' => 'required',
            'customer_name' => 'required',
            'status' => 'required',
            // 'shift_from' => 'required|date_format:H:i',
            // 'shift_to' => 'required|date_format:H:i|after:shift_from',
            'expected_start_time' => 'required|date_format:Y-m-d',
            'expected_end_time' => 'required|date_format:Y-m-d|after_or_equal:expected_start_time',
            'product_export_requests' => 'required',

            'product_repairs' => 'nullable',
            'product_repairs.*.device_error_id' => 'required',
            'product_repairs.*.device_error_name' => 'required',
            'product_repairs.*.type' => 'required',
            'product_repairs.*.product_name' => 'required',
            'product_repairs.*.product_id' => 'required',
            'product_repairs.*.rate_effort_approve' => 'nullable|numeric|min:0',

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
            'product_warrantys.*.rate_effort_approve' => 'nullable|numeric|min:0',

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
            'extend_products.*.services.*.rate_effort_approve' => 'nullable|numeric|min:0',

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
            'work_p3.*.rate_effort_approve' => 'required|numeric|min:0',

            // 'executors' => 'required|array',
            // 'executors.*.employee_id' => 'required',
            // 'executors.*.rate_effort' => 'required|numeric|min:0|not_in:0',
            // 'executors.*.bill_do_first' => 'nullable|exists:wr_assign_tasks,id',

            'other_services' => 'nullable|array',
            'other_services.*.name' => 'required',
            'other_services.*.price' => 'required',

            'assembly' => 'nullable|array',
            'assembly.*.rate_effort_approve' => 'required|numeric|min:0',
        ];
        $product_repairs = $this->has('product_repairs') && is_string($this->product_repairs) ? json_decode($this->product_repairs, true) : $this->product_repairs;
        if ($product_repairs) {
            foreach ($product_repairs as $index=>$repair) {
                if (@$repair['serial'] == '') {
                    if (isset($repair['is_completed']) && $repair['is_completed'] == 1) {
                        $rules['product_repairs.'.$index.'.serial']  = 'required';
                    }
                    if (isset($repair['services'])) {
                        foreach ($repair['services'] as $service) {
                            if (isset($service['is_completed']) && $service['is_completed'] == 1) {
                                $rules['product_repairs.'.$index.'.serial']  = 'required';
                                break;
                            }
                        }
                    }
                    if (isset($repair['items'])) {
                        foreach ($repair['items'] as $item) {
                            if (isset($item['is_completed']) && $item['is_completed'] == 1) {
                                $rules['product_repairs.'.$index.'.serial']  = 'required';
                                break;
                            }
                        }
                    }
                }
                if (isset($repair['is_completed']) && $repair['is_completed'] == 1) {
                    $rules['product_repairs.'.$index.'.rate_effort_approve']  = 'required|numeric|min:0';
                }
            }
        }

        $product_warrantys = $this->has('product_warrantys') && is_string($this->product_warrantys) ? json_decode($this->product_warrantys, true) : $this->product_warrantys;
        if ($product_warrantys) {
            foreach ($product_warrantys as $index=>$warranty) {
                if (@$warranty['serial'] == '') {
                    if (isset($warranty['is_completed']) && $warranty['is_completed'] == 1) {
                        $rules['product_warrantys.'.$index.'.serial']  = 'required';
                    }
                    if (isset($warranty['services'])) {
                        foreach ($warranty['services'] as $service) {
                            if (isset($service['is_completed']) && $service['is_completed'] == 1) {
                                $rules['product_warrantys.'.$index.'.serial']  = 'required';
                                break;
                            }
                        }
                    }
                    if (isset($warranty['items'])) {
                        foreach ($warranty['items'] as $item) {
                            if (isset($item['is_completed']) && $item['is_completed'] == 1) {
                                $rules['product_warrantys.'.$index.'.serial']  = 'required';
                                break;
                            }
                        }
                    }
                }
                if (isset($warranty['is_completed']) && $warranty['is_completed'] == 1) {
                    $rules['product_warrantys.'.$index.'.rate_effort_approve']  = 'required|numeric|min:0';
                }
            }
        }

        $extend_products = $this->has('extend_products') && is_string($this->extend_products) ? json_decode($this->extend_products, true) : $this->extend_products;
        if ($extend_products) {
            foreach ($extend_products as $index => $extend) {
                if (isset($extend['is_completed']) && $extend['is_completed'] == 1) {
                    $rules['extend_products.'.$index.'.serial']  = 'required';
                }
                if (isset($extend['services'])) {
                    foreach ($extend['services'] as $index1 => $service) {
                        if (isset($service['is_completed']) && $service['is_completed'] == 1) {
                            $rules['extend_products.'.$index.'.serial']  = 'required';
                            break;
                        }
                        if (isset($service['is_completed']) && $service['is_completed'] == 1) {
                            $rules['extend_products.'.$index.'.services'.$index1.'.rate_effort_approve']  = 'required|numeric|min:0';
                        }
                    }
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

        ];
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'assembly' => $this->has('assembly') && is_string($this->assembly) ? json_decode($this->assembly, true) : $this->assembly,
            'product_repairs' => $this->has('product_repairs') && is_string($this->product_repairs) ? json_decode($this->product_repairs, true) : $this->product_repairs,
            'product_warrantys' => $this->has('product_warrantys') && is_string($this->product_warrantys) ? json_decode($this->product_warrantys, true) : $this->product_warrantys,
            'extend_products' => $this->has('extend_products') && is_string($this->extend_products) ? json_decode($this->extend_products, true) : $this->extend_products,
        ]);
    }

}
