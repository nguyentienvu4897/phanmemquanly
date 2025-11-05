<?php

namespace App\Model\Customers;

use Illuminate\Database\Eloquent\Model;
use App\Model\Sale\DeviceError;
use App\Model\Sale\DeviceErrorProduct;
use App\Product;
use Illuminate\Database\Eloquent\Collection;

class WarrantyRepairHandleRequestProduct extends Model
{

    protected $fillable = [
        'product_id',
        'warranty_repair_handle_request_id',
        'product_name',
        'product_no_sale_name',
        'brand_id',
        'brand_name',
        'handover_acceptance_record_code',
        'model_id',
        'model_name',
        'product_type',
        'product_type_name',
        'request_description',
        'serial',
        'serial_id',
        'add_serial',
        'supplier_id',
        'supplier_name',
        'type',
        'attachment',
        'device_error_id',
        'action_id',
        'note'
    ];


    public function device_error()
    {
        return $this->belongsTo(DeviceError::class);
    }

    public function device_error_manage()
    {
        return $this->hasMany(WarrantyRepairHandleRequestProductManageDeviceError::class, 'warranty_repair_handle_request_product_id', 'id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function getDeviceErrorsAttribute()
    {
        $deviceErrorIds = DeviceErrorProduct::where('product_id', $this->product_id)->pluck('device_error_id')->toArray();
        $deviceError = DeviceError::whereIn('id', $deviceErrorIds)->select('id', 'name')->get();
        return $deviceError;
    }

    public function getDeviceErrorDetailAttribute_()
    {
        $deviceError = $this->device_error_manage;
        $company = \Auth::user()->info->company;
        $device_error_name = [];
        $engineering_work = 0;
        $sell_engineering_work = 0;
        $services = [];
        $product_items = [];
        $device_error_id = [];
        $device_error_old = [];
        foreach ($deviceError as $device) {
            $deviceObj = $device->device_error;
            $device_error_name[$device->id] = $deviceObj->name;
            $engineering_work += round($company->work_price * $deviceObj->recipe_work_norm, 0);
            $sell_engineering_work += $deviceObj->price;
            $device_error_id[$deviceObj->id] = $deviceObj->id;
            $device_error_old[$deviceObj->id] = [
                'device_error_name' => $deviceObj->name,
                'engineering_work' => round($company->work_price * $deviceObj->recipe_work_norm, 0),
                'sell_engineering_work' => $deviceObj->price
            ];
            foreach ($deviceObj->device_error_costs as $device_error_cost) {
                $item = [
                    'cost_id' => $device_error_cost->cost_id,
                    'price' => $device_error_cost->price,
                    'sell_price' => $device_error_cost->price_service,
                    'cost_name' => $device_error_cost->cost->name,
                    'type' => 1
                ];
                $services[] = $item;
                $device_error_old[$deviceObj->id]['service'][] = $item;
            }
            foreach ($deviceObj->product_items as $product_item) {
                $productData = $product_item->product->data ?? null;
                $item = [
                    'product_id' => $product_item->product_id,
                    'price' => 0,
                    'sell_price' => $product_item->product->base_price,
                    'unit_id' => $product_item->product->base_unit->id,
                    'unit_name' => $product_item->product->base_unit->name,
                    'product_name' => $product_item->product->name,
                    'units' => $productData['units'] ?? []
                ];
                $product_items[] = $item;
                $device_error_old[$deviceObj->id]['product_items'][] = $item;
            }
        }
        $unique = array_values(array_unique(array_map(function($element) {
            return [
              'cost_id' => $element['cost_id'],
              'sell_price' => $element['sell_price'],
            ];
        }, $services), SORT_REGULAR));
        $service_arr = array_values(array_intersect_key($services, $unique));

        $unique = array_values(array_unique(array_map(function($element) {
            return [
              'product_id' => $element['product_id'],
              'sell_price' => $element['sell_price'],
            ];
        }, $product_items), SORT_REGULAR));
        $product_item_arr = array_values(array_intersect_key($product_items, $unique));

        $result = [
            'device_error_name' => implode(', ', $device_error_name),
            'engineering_work' => $engineering_work,
            'sell_engineering_work' => $sell_engineering_work,
            'services' => $service_arr,
            'product_items' => $product_item_arr,
            'device_error_id' => implode(',', $device_error_id),
            'device_error_old' => $device_error_old
        ];

        $result['choose_services'] = $result['services'];
        $result['choose_product_items'] = $result['product_items'];
        return $result;
    }

    public function getDeviceErrorDetailAttribute()
    {
        $deviceError = $this->device_error_manage;
        $company = \Auth::user()->info->company;
        $device_error_name = [];
        $engineering_work = 0;
        $sell_engineering_work = 0;
        $services = [];
        $product_items = [];
        $device_error_id = [];
        $device_error_old = [];
        foreach ($deviceError as $device) {
            $deviceObj = $device->device_error;
            $device_error_name[$device->id] = $deviceObj->name;
            $engineering_work += round($company->work_price * $deviceObj->recipe_work_norm, 0);
            $sell_engineering_work += $deviceObj->price;
            $device_error_id[$deviceObj->id] = $deviceObj->id;
            $device_error_old[$deviceObj->id] = [
                'device_error_id' => $deviceObj->id,
                'device_error_name' => $deviceObj->name,
                'engineering_work' => round($company->work_price * $deviceObj->recipe_work_norm, 0),
                'sell_engineering_work' => $deviceObj->price
            ];
            foreach ($deviceObj->device_error_costs as $device_error_cost) {
                $item = [
                    'cost_id' => $device_error_cost->cost_id,
                    'price' => $device_error_cost->price,
                    'sell_price' => $device_error_cost->price_service,
                    'cost_name' => $device_error_cost->cost->name,
                    'type' => 1
                ];
                $services[] = $item;
                $device_error_old[$deviceObj->id]['service'][] = $item;
            }
            foreach ($deviceObj->product_items as $product_item) {
                $productData = $product_item->product->data ?? null;
                $item = [
                    'product_id' => $product_item->product_id,
                    'price' => 0,
                    'sell_price' => $product_item->product->base_price,
                    'unit_id' => $product_item->product->base_unit->id,
                    'unit_name' => $product_item->product->base_unit->name,
                    'product_name' => $product_item->product->name,
                    'units' => $productData['units'] ?? []
                ];
                $product_items[] = $item;
                $device_error_old[$deviceObj->id]['product_items'][] = $item;
            }
        }
        $unique = array_values(array_unique(array_map(function($element) {
            return [
                'cost_id' => $element['cost_id'],
                'sell_price' => $element['sell_price'],
            ];
        }, $services), SORT_REGULAR));
        $service_arr = array_values(array_intersect_key($services, $unique));

        $unique = array_values(array_unique(array_map(function($element) {
            return [
                'product_id' => $element['product_id'],
                'sell_price' => $element['sell_price'],
            ];
        }, $product_items), SORT_REGULAR));
        $product_item_arr = array_values(array_intersect_key($product_items, $unique));

        $result = [
            'device_error_name' => implode(', ', $device_error_name),
            'engineering_work' => $engineering_work,
            'sell_engineering_work' => $sell_engineering_work,
            'services' => $service_arr,
            'product_items' => $product_item_arr,
            'device_error_id' => implode(',', $device_error_id),
            'device_error_old' => $device_error_old
        ];

        $result['choose_services'] = $result['services'];
        $result['choose_product_items'] = $result['product_items'];
        return $result;
    }

}
