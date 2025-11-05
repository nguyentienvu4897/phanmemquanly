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
class WarrantyRepairServiceQuotaionStoreRequest extends BaseRequest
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
        if ($this->isCreate) {
            $rules = [
                'warranty_repair_handle_request_id' => 'required|exists:warranty_repair_handle_requests,id',
                'warranty_repair_request_id' => 'required|exists:warranty_repair_requests,id',
                'wr_information_id' => 'required|exists:wr_service_quotations,id',
                'customer_id' => 'required|exists:customers,id',
                'customer_name' => 'required',
                'customer_mobile' => 'nullable',
                'customer_address' => 'required',
                'customer_contact_name' => 'required',
                'quotation_term' => 'required',
                'footer' => 'required',
                'status' => 'required|in:1,2',
                'vat_percent' => 'required',
                'delivery_place' => 'required|string',

                'product_repairs' => 'nullable|array',
                'product_repairs.*.device_error_id' => 'required',
                'product_repairs.*.device_error_name' => 'required',
                'product_repairs.*.type' => 'required',
                'product_repairs.*.serial_id' => 'nullable|exists:serials,id',
                'product_repairs.*.serial' => 'required',
                'product_repairs.*.product_name' => 'required',
                'product_repairs.*.product_id' => 'required',
                'product_repairs.*.discount_cost' => 'required',
                'product_repairs.*.engineering_work' => 'required',
                'product_repairs.*.sell_engineering_work' => 'required',
                'product_repairs.*.total_cost' => 'required',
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

                'product_repairs.*.services' => 'nullable|array',
                'product_repairs.*.services.*.cost_name' => 'required',
                'product_repairs.*.services.*.discount_cost' => 'required',
                'product_repairs.*.services.*.price' => 'required',
                'product_repairs.*.services.*.sell_price' => 'required',
                'product_repairs.*.services.*.total_cost' => 'required',
                'product_repairs.*.services.*.total_sell_price' => 'required',
                'product_repairs.*.services.*.quantity' => 'required',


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
                'product_warrantys.*.serial_id' => 'nullable|exists:serials,id',
                'product_warrantys.*.serial' => 'required',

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

                'extend_products' => 'nullable|array',
                'extend_products.*.product_id' => 'required',
                'extend_products.*.product_name' => 'required',
                'extend_products.*.type' => 'required',
                'extend_products.*.serial_id' => 'nullable|exists:serials,id',
                'extend_products.*.serial' => 'required',

                'extend_products.*.services.*.level_id' => 'required',
                'extend_products.*.services.*.service_id' => 'required',
                'extend_products.*.services.*.service_name' => 'required',
                'extend_products.*.services.*.level_name' => 'required',
                'extend_products.*.services.*.quantity' => 'required',
                'extend_products.*.services.*.price' => 'required',
                'extend_products.*.services.*.total_sell_price' => 'required',
                'extend_products.*.services.*.total_price' => 'required',
                'extend_products.*.services.*.discount_cost' => 'required',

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

                'merchandises' => 'nullable|array',
                'merchandises.*.product_id' => 'required|exists:products,id',
                'merchandises.*.qty' => 'required',
                'merchandises.*.price' => 'required',

                'attachments' => 'nullable|array',
                'attachments.*' => 'required|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg|max:13048',
            ];

            $product_warrantys = $this->product_warrantys;
            $product_warranty_serials = array_map(function ($product) {
                return [
                    'product_id'=>$product['product_id'],
                    'product_name'=>$product['product_name'],
                    'product_no_sale_name'=>$product['product_no_sale_name'],
                    'serial' => $product['serial'],
                    'device_error_id' => $product['device_error_id'],
                    'device_error_name' => $product['device_error_name'],
                    'type' => $product['type'],
                ];
            }, $product_warrantys ?? []);

            if (!empty($product_warranty_serials)) {
                foreach ($product_warrantys as $index => $product) {
                    $exist = array_filter($product_warranty_serials, function($item) use ($product) {
                        return $item['product_id'] == $product['product_id'] && $item['product_name'] == $product['product_name'] && $item['product_no_sale_name'] == $product['product_no_sale_name']
                                && $item['serial'] == $product['serial'] && $item['device_error_id'] == $product['device_error_id'] && $item['device_error_name'] == $product['device_error_name'] && $item['type'] == $product['type'];
                    });
                    if (count($exist) > 1) {
                        $rules['product_warrantys.'.$index.'.serial']  = [
                            'required',
                            function ($attribute, $value, $fail) use ($product) {
                                $fail('Số serial "'.$product['serial'].'" đang bị trùng');
                            }
                        ];
                    }
                }
            }

            $product_repairs = $this->product_repairs;
            $product_repair_serials = array_map(function ($product) {
                return [
                    'product_id'=>$product['product_id'],
                    'product_name'=>$product['product_name'],
                    'product_no_sale_name'=>$product['product_no_sale_name'],
                    'serial' => $product['serial'],
                    'device_error_id' => $product['device_error_id'],
                    'device_error_name' => $product['device_error_name'],
                    'type' => $product['type'],
                ];
            }, $product_repairs ?? []);

            if (!empty($product_repair_serials)) {
                foreach ($product_repairs as $index => $product) {
                    $exist = array_filter($product_repair_serials, function($item) use ($product) {
                        return $item['product_id'] == $product['product_id'] && $item['product_name'] == $product['product_name'] && $item['product_no_sale_name'] == $product['product_no_sale_name']
                                && $item['serial'] == $product['serial'] && $item['device_error_id'] == $product['device_error_id'] && $item['device_error_name'] == $product['device_error_name'] && $item['type'] == $product['type'];
                    });
                    if (count($exist) > 1) {
                        $rules['product_repairs.'.$index.'.serial']  = [
                            'required',
                            function ($attribute, $value, $fail) use ($product) {
                                $fail('Số serial "'.$product['serial'].'" đang bị trùng');
                            }
                        ];
                    }
                }
            }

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
                            function ($attribute, $value, $fail) use ($product) {
                                $fail('Số serial "'.$product['serial'].'" đang bị trùng trong danh mục thiết bị cần bảo dưỡng');
                            }
                        ];
                    }
                }
            }

            return $rules;
        }
        $rules = [
            'warranty_repair_handle_request_id' => 'nullable|exists:warranty_repair_handle_requests,id',
            'warranty_repair_request_id' => 'nullable|exists:warranty_repair_requests,id',
            'wr_information_id' => 'nullable|exists:wr_service_quotations,id',
            'customer_id' => 'required|exists:customers,id',
            'customer_name' => 'required',
            'customer_mobile' => 'nullable',
            'customer_address' => 'required',
            'customer_contact_name' => 'required',
            'quotation_term' => 'required',
            'footer' => 'required',
            'status' => 'required|in:1,2',
            'vat_percent' => 'required',
            'delivery_place' => 'required|string',


            'product_repairs' => 'nullable|array',
            'product_repairs.*.device_error_id' => 'required',
            'product_repairs.*.device_error_name' => 'required',
            'product_repairs.*.type' => 'required',
            'product_repairs.*.product_name' => 'required',
            'product_repairs.*.product_id' => 'required',
            'product_repairs.*.discount_cost' => 'required',
            'product_repairs.*.engineering_work' => 'required',
            'product_repairs.*.sell_engineering_work' => 'nullable',
            'product_repairs.*.total_cost' => 'required',
            'product_repairs.*.total_sell_engineering_work' => 'required',
            'product_repairs.*.engineering_work_qty' => 'required',
            'product_repairs.*.serial_id' => 'nullable|exists:serials,id',
            'product_repairs.*.serial' => 'required',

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

            'product_repairs.*.services' => 'nullable|array',
            'product_repairs.*.services.*.cost_name' => 'required',
            'product_repairs.*.services.*.discount_cost' => 'required',
            'product_repairs.*.services.*.price' => 'required',
            'product_repairs.*.services.*.sell_price' => 'required',
            'product_repairs.*.services.*.total_cost' => 'required',
            'product_repairs.*.services.*.total_sell_price' => 'required',
            'product_repairs.*.services.*.quantity' => 'required',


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
            'product_warrantys.*.serial_id' => 'nullable|exists:serials,id',
            'product_warrantys.*.serial' => 'required',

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

            'extend_products' => 'nullable|array',
            'extend_products.*.product_id' => 'required',
            'extend_products.*.product_name' => 'required',
            'extend_products.*.type' => 'required',
            'extend_products.*.serial_id' => 'nullable|exists:serials,id',
            'extend_products.*.serial' => 'required',

            'extend_products.*.services.*.level_id' => 'required',
            'extend_products.*.services.*.service_id' => 'required',
            'extend_products.*.services.*.service_name' => 'required',
            'extend_products.*.services.*.level_name' => 'required',
            'extend_products.*.services.*.quantity' => 'required',
            'extend_products.*.services.*.price' => 'required',
            'extend_products.*.services.*.total_sell_price' => 'required',
            'extend_products.*.services.*.total_price' => 'required',
            'extend_products.*.services.*.discount_cost' => 'required',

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

            'merchandises' => 'nullable|array',
            'merchandises.*.product_id' => 'required|exists:products,id',
            'merchandises.*.qty' => 'required',
            'merchandises.*.price' => 'required',

            'attachments' => 'nullable|array',
            'attachments.*' => 'required|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg|max:13048',
        ];

        $product_warrantys = $this->product_warrantys;
        $product_warranty_serials = array_map(function ($product) {
            return [
                'product_id'=>$product['product_id'],
                'product_name'=>$product['product_name'],
                'product_no_sale_name'=>$product['product_no_sale_name'],
                'serial' => $product['serial'],
                'device_error_id' => $product['device_error_id'],
                'device_error_name' => $product['device_error_name'],
                'type' => $product['type'],
            ];
        }, $product_warrantys ?? []);

        if (!empty($product_warranty_serials)) {
            foreach ($product_warrantys as $index => $product) {
                $exist = array_filter($product_warranty_serials, function($item) use ($product) {
                    return $item['product_id'] == $product['product_id'] && $item['product_name'] == $product['product_name'] && $item['product_no_sale_name'] == $product['product_no_sale_name']
                            && $item['serial'] == $product['serial'] && $item['device_error_id'] == $product['device_error_id'] && $item['device_error_name'] == $product['device_error_name'] && $item['type'] == $product['type'];
                });
                if (count($exist) > 1) {
                    $rules['product_warrantys.'.$index.'.serial']  = [
                        'required',
                        function ($attribute, $value, $fail) use ($product) {
                            $fail('Số serial "'.$product['serial'].'" đang bị trùng');
                        }
                    ];
                }
            }
        }

        $product_repairs = $this->product_repairs;
        $product_repair_serials = array_map(function ($product) {
            return [
                'product_id'=>$product['product_id'],
                'product_name'=>$product['product_name'],
                'product_no_sale_name'=>$product['product_no_sale_name'],
                'serial' => $product['serial'],
                'device_error_id' => $product['device_error_id'],
                'device_error_name' => $product['device_error_name'],
                'type' => $product['type'],
            ];
        }, $product_repairs ?? []);

        if (!empty($product_repair_serials)) {
            foreach ($product_repairs as $index => $product) {
                $exist = array_filter($product_repair_serials, function($item) use ($product) {
                    return $item['product_id'] == $product['product_id'] && $item['product_name'] == $product['product_name'] && $item['product_no_sale_name'] == $product['product_no_sale_name']
                            && $item['serial'] == $product['serial'] && $item['device_error_id'] == $product['device_error_id'] && $item['device_error_name'] == $product['device_error_name'] && $item['type'] == $product['type'];
                });
                if (count($exist) > 1) {
                    $rules['product_repairs.'.$index.'.serial']  = [
                        'required',
                        function ($attribute, $value, $fail) use ($product) {
                            $fail('Số serial "'.$product['serial'].'" đang bị trùng');
                        }
                    ];
                }
            }
        }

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
                        function ($attribute, $value, $fail) use ($product) {
                            $fail('Số serial "'.$product['serial'].'" đang bị trùng trong danh mục thiết bị cần bảo dưỡng');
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

        ];
    }

}
