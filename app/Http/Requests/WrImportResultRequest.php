<?php

namespace App\Http\Requests;

use App\Model\Common\Serial;
use App\Model\Customers\WrImportResult;
use App\Model\Sale\Customer;
use Illuminate\Support\Facades\Log;

/**
 * Truck API Request
 *
 * Class WarrantyStoreRequest
 * @package Modules\Api\Http\Requests
 * @property-read $products
 */
class WrImportResultRequest extends BaseRequest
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

    protected function prepareForValidation()
    {
        $this->merge([
            'product_assembly' => $this->has('product_assembly') && is_string($this->product_assembly) ? json_decode($this->product_assembly, true) : $this->product_assembly,
            'product_repairs' => $this->has('product_repairs') && is_string($this->product_repairs) ? json_decode($this->product_repairs, true) : $this->product_repairs,
            'product_warrantys' => $this->has('product_warrantys') && is_string($this->product_warrantys) ? json_decode($this->product_warrantys, true) : $this->product_warrantys,
        ]);
    }

    public function rules(): array
    {
        $rules = [
            'wr_assign_task_id' => 'required|exists:wr_assign_tasks,id',
            'customer_id' => 'required',
            'status' => 'required',
            // 'wr_assign_task_timesheet' => 'required',
            // 'wr_assign_task_timesheet.*.checkin_actual' => 'required',
            // 'wr_assign_task_timesheet.*.checkout_actual' => 'required'

            // 'product_warrantys.*.serial_id' => 'nullable|exists:serials,id',
            'product_warrantys.*.serial' => 'required_if:product_warrantys.*.is_completed,1|not_in:0',

            // 'product_repairs.*.serial_id' => 'nullable|exists:serials,id',
            'product_repairs.*.serial' => 'required_if:product_repairs.*.is_completed,1|not_in:0',

            // 'extend_products.*.serial_id' => 'nullable|exists:serials,id',
            'extend_products.*.serial' => 'required_if:extend_products.*.is_completed,1|not_in:0',

            'works' => 'nullable|array',
            'works.*.work_name' => 'required',
            'works.*.rate_effort' => 'required',
        ];
        $keys = [];
        if ($this->product_warrantys && count($this->product_warrantys) > 0) {
            foreach ($this->product_warrantys as $product) {
                if ($product['is_completed']) {
                    $keys[] = 'pw';
                    break;
                }
            }
        }

        if ($this->product_repairs && count($this->product_repairs) > 0) {
            foreach ($this->product_repairs as $product) {
                if ($product['is_completed']) {
                    $keys[] = 'pr';
                    break;
                }
            }
        }
        if ($this->revenue_costs && count($this->revenue_costs) > 0) {
            foreach ($this->revenue_costs as $cost) {
                if ($cost['is_completed']) {
                    $keys[] = 'rc';
                    break;
                }
            }
        }

        if ($this->product_assembly && count($this->product_assembly) > 0) {
            $product_assembly_serials = array_map(function ($product) {
                return [
                    'product_id'=>$product['product_id'],
                    'product_name'=>$product['product_name'],
                    'serial' => $product['serial'] ?? null,
                ];
            }, $this->product_assembly);
            foreach ($this->product_assembly as $product) {
                if ($product['is_completed']) {
                    $keys[] = 'pa';
                    break;
                }
            }
            foreach ($this->product_assembly as $index => $product) {
                if (isset($product['is_completed']) && $product['is_completed']) {
                    $rules['product_assembly.'.$index.'.serial']  = 'required|not_in:0';
                    if($product['serial']) {
                        $existsSerial = Serial::query()->where('serial', $product['serial'])->first();
                        if($existsSerial && $existsSerial->product_id != $product['product_id']) {
                            $rules['product_assembly.'.$index.'.serial']  = 'required|unique:serials,serial';
                        }
                        $exist_flow_serial = array_filter($product_assembly_serials, function($item) use ($product) {
                            return $item['serial'] == @$product['serial'];
                        });
                        if (count($exist_flow_serial) > 1) {
                            $rules['product_assembly.'.$index.'.serial']  = [
                                'required',
                                'unique:serials,serial',
                                function($attribute, $value, $fail) use ($product) {
                                    $fail('Số serial "'.$product['serial'].'" đang bị trùng');
                                }
                            ]; // Các dòng hàng không được trùng seri, trong trường hợp lắp đặt bàn giao
                        }
                    }
                }
            }
        }
        $wr_import_result = WrImportResult::query()->find($this->route('id'));
        $attachments = $this->attachments;
        $wr_attachments = $wr_import_result ? json_decode($wr_import_result->attachments, true) : [];
        foreach ($keys as $key) {
            if (!isset($wr_attachments[$key]) && !isset($attachments[$key])) {
                $rules = array_merge($rules, [
                    'attachments.'. $key => 'required',
                    'attachments.'.$key.'.*' => 'required|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg'
                ]);
            }

        }

        // $productOfCustomer = Customer::getListProductOfCustomer($this->customer_id);

        if ($this->product_warrantys && count($this->product_warrantys) > 0) {
            $product_warrantys = $this->product_warrantys;
            $product_warranty_serials = array_map(function ($product) {
                return [
                    'product_id'=> $product['product_id'],
                    'product_name'=> $product['product_name'],
                    'product_no_sale_name'=> $product['product_no_sale_name'] ?? null,
                    'device_error_id'=> $product['device_error_id'] ?? null,
                    'device_error_name'=> $product['device_error_name'] ?? null,
                    'serial_old' => $product['serial_old'] ?? null,
                    'serial' => $product['serial'] ?? null,
                    'product_type' => $product['product_type'] ?? null,
                ];
            }, $product_warrantys);
            foreach ($this->product_warrantys as $index => $product) {
                if ($product['is_completed'] && $product['serial']) {
                    $exist_flow_old_serial = array_filter($product_warranty_serials, function($item) use ($product) {
                        return $item['product_id'] == $product['product_id'] && $item['product_type'] == $product['product_type'] && $item['product_name'] == $product['product_name']
                        && $item['product_no_sale_name'] == @$product['product_no_sale_name'] && $item['serial_old'] == $product['serial_old'];
                    });

                    $exist_flow_serial = array_filter($product_warranty_serials, function($item) use ($product) {
                        return $item['product_id'] == $product['product_id'] && $item['product_type'] == $product['product_type'] && $item['product_name'] == $product['product_name']
                        && $item['product_no_sale_name'] == @$product['product_no_sale_name'] && $item['serial_old'] == @$product['serial_old'] && $item['serial'] == @$product['serial'];
                    });

                    $exist_follow_device_error = array_filter($product_warranty_serials, function($item) use ($product) {
                        return $item['product_id'] == $product['product_id'] && $item['product_type'] == $product['product_type'] && $item['product_name'] == $product['product_name']
                        && $item['product_no_sale_name'] == @$product['product_no_sale_name'] && $item['device_error_id'] == ($product['device_error_id'] ?? null) && $item['device_error_name'] == ($product['device_error_name'] ?? null) && $item['serial'] == @$product['serial'];
                    });

                    // $exist_product_of_customers = array_reduce($productOfCustomer, function ($carry, $item) use ($product) {
                    //     if (
                    //         is_null($carry) &&
                    //         $item['product_id'] == $product['product_id'] &&
                    //         $item['type'] == $product['product_type'] &&
                    //         $item['product_name'] == $product['product_name'] &&
                    //         (isset($item['product_no_sale_name']) ? $item['product_no_sale_name'] == $product['product_no_sale_name'] : true)
                    //     ) {
                    //         $carry = $item;
                    //     }
                    //     return $carry;
                    // }, null);

                    if (count($exist_follow_device_error) > 1) {
                        $rules['product_warrantys.'.$index.'.serial']  = [
                            'required_if:product_warrantys.*.is_completed,1',
                            function($attribute, $value, $fail) use ($product) {
                                $fail('Số serial "'.$product['serial'].'" đang bị trùng');
                            }
                        ]; // Không nhập cùng serial trên 1 lỗi thiết bị
                    }
                    $count_serials = isset($product['serials']) ? count($product['serials']) : 0;
                    if ($product['product_stock_qty'] - $count_serials > 0) {
                        if (count($exist_flow_old_serial) != count($exist_flow_serial)) {
                            $rules['product_warrantys.'.$index.'.serial']  = [
                                'required_if:product_warrantys.*.is_completed,1',
                                function($attribute, $value, $fail) use ($product) {
                                    $fail('"'.$product['product_name'].'" cần nhập cùng serial');
                                }
                            ]; // Cần nhập cùng serial khi có serial_old giống nhau
                        }
                    }
                    // else {
                    //     $exist_serial = array_filter($exist_product_of_customers[0]['serials'], function($item) use ($product) {
                    //         return $item->serial == $product['serial'];
                    //     });
                    //     if (count($exist_serial) == 0) {
                    //         $rules['product_warrantys.'.$index.'.serial']  = [
                    //             'required_if:product_warrantys.*.is_completed,1',
                    //             function($attribute, $value, $fail) {
                    //                 $fail('Nhập đúng serial đã tồn tại trong danh sách thiết bị của khách hàng');
                    //             }
                    //         ]; // Cần nhập đúng serial đã tồn tại trong danh sách thiết bị của khách hàng
                    //     }
                    // }

                }
            }
        }

        if ($this->product_repairs && count($this->product_repairs) > 0) {
            $product_repairs = $this->product_repairs;
            $product_repair_serials = array_map(function ($product) {
                return [
                    'product_id'=>$product['product_id'],
                    'product_name'=>$product['product_name'],
                    'product_no_sale_name'=>$product['product_no_sale_name'] ?? null,
                    'device_error_id'=>$product['device_error_id'] ?? null,
                    'device_error_name'=>$product['device_error_name'] ?? null,
                    'serial_old' => $product['serial_old'] ?? null,
                    'serial' => $product['serial'] ?? null,
                    'product_type' => $product['product_type'] ?? null,
                ];
            }, $product_repairs);
            foreach ($this->product_repairs as $index => $product) {
                if ($product['is_completed'] && $product['serial']) {
                    $exist_follow_old_serial = array_filter($product_repair_serials, function($item) use ($product) {
                        return $item['product_id'] == $product['product_id'] && $item['product_type'] == $product['product_type'] && $item['product_name'] == $product['product_name']
                        && $item['product_no_sale_name'] == @$product['product_no_sale_name'] && $item['serial_old'] == @$product['serial_old'];
                    });

                    $exist_follow_serial = array_filter($product_repair_serials, function($item) use ($product) {
                        return $item['product_id'] == $product['product_id'] && $item['product_type'] == $product['product_type'] && $item['product_name'] == $product['product_name']
                        && $item['product_no_sale_name'] == @$product['product_no_sale_name'] && $item['serial_old'] == @$product['serial_old'] && $item['serial'] == @$product['serial'];
                    });

                    $exist_follow_device_error = array_filter($product_repair_serials, function($item) use ($product) {
                        return $item['product_id'] == $product['product_id'] && $item['product_type'] == $product['product_type'] && $item['product_name'] == $product['product_name']
                        && $item['product_no_sale_name'] == @$product['product_no_sale_name'] && $item['device_error_id'] == ($product['device_error_id'] ?? null) && $item['device_error_name'] == ($product['device_error_name'] ?? null) && $item['serial'] == @$product['serial'];
                    });

                    // $exist_product_of_customers = array_reduce($productOfCustomer, function ($carry, $item) use ($product) {
                    //     if (
                    //         is_null($carry) &&
                    //         $item['product_id'] == $product['product_id'] &&
                    //         $item['type'] == $product['product_type'] &&
                    //         $item['product_name'] == $product['product_name'] &&
                    //         (isset($item['product_no_sale_name']) ? $item['product_no_sale_name'] == $product['product_no_sale_name'] : true)
                    //     ) {
                    //         $carry = $item;
                    //     }
                    //     return $carry;
                    // }, null);

                    if (count($exist_follow_device_error) > 1) {
                        $rules['product_repairs.'.$index.'.serial']  = [
                            'required_if:product_repairs.*.is_completed,1',
                            function($attribute, $value, $fail) use ($product) {
                                $fail('Số serial "'.$product['serial'].'" đang bị trùng');
                            }
                        ]; // Không nhập cùng serial trên 1 lỗi thiết bị
                    }
                    $count_serials = isset($product['serials']) ? count($product['serials']) : 0;
                    if ($product['product_stock_qty'] - $count_serials > 0) {
                        if (count($exist_follow_old_serial) != count($exist_follow_serial)) {
                            $rules['product_repairs.'.$index.'.serial']  = [
                                'required_if:product_repairs.*.is_completed,1',
                                function($attribute, $value, $fail) use ($product) {
                                    $fail('"'.$product['product_name'].'" cần nhập cùng serial');
                                }
                            ]; // Cần nhập cùng serial khi có serial_old giống nhau
                        }
                    }
                    // else {
                    //     $exist_serial = in_array($product['serial'], $exist_product_of_customers['serials']->pluck('serial')->toArray());
                    //     if (!$exist_serial) {
                    //         $rules['product_repairs.'.$index.'.serial']  = [
                    //             'required_if:product_repairs.*.is_completed,1',
                    //             function($attribute, $value, $fail) {
                    //                 $fail('Nhập đúng serial đã tồn tại trong danh sách thiết bị của khách hàng');
                    //             }
                    //         ]; // Cần nhập đúng serial đã tồn tại trong danh sách thiết bị của khách hàng
                    //     }
                    // }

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
            'product_warrantys.*.serial.not_in' => 'Không ghi nhận số 0',
            'product_repairs.*.serial.not_in' => 'Không ghi nhận số 0',
            'extend_products.*.serial.not_in' => 'Không ghi nhận số 0',
            'product_assembly.*.serial.not_in' => 'Không ghi nhận số 0',
        ];
    }

}
