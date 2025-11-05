<?php

namespace App\Http\Requests;


use Illuminate\Validation\Rule;

/**
 * Truck API Request
 *
 * Class HandoverRecordStoreRequest
 * @package Modules\Api\Http\Requests
 * @property-read $warehouse_exports_ids
 * @property-read $attachment
 * @property-read $products
 */
class AddExternalEquipmentCustomerRequest extends BaseRequest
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
        $product_no_sale = $this->get('product_no_sale');
        $product_id = $this->product_id;
        $customer_id = $this->customer_id;
        $product_no_sale_name = $this->product_no_sale_name;
        $rule = [
            'product_id' => 'required|exists:products,id',
//            'supplier_id' => 'required|exists:customers,id',
            'qty' => 'required|integer|min:1',
//            'used_place' => 'required|string',
//            'status' => 'required|integer|in:1,2,3',
//            'used_time' => 'required|integer|min:1',
        ];

        if($product_no_sale == 'true') {
            $rule['product_no_sale_name'] = 'required';
            $rule['product_id'] = Rule::unique('external_equipments')->where(function ($query) use($product_id, $customer_id, $product_no_sale_name) {
                return $query->where('product_id', $product_id)->where('customer_id', $customer_id)->where('product_no_sale_name', $product_no_sale_name);
            });
        } else {
            $rule['product_id'] = Rule::unique('external_equipments')->where(function ($query) use($product_id, $customer_id) {
                return $query->where('product_id', $product_id)->where('customer_id', $customer_id);
            });
        }

        $rule['customer_service'] = 'required';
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
            'product_id.required' => 'Bắt buộc phải nhập',
            'product_id.exists' => 'Không tồn tại',
            'supplier_id.required' => 'Bắt buộc phải nhập',
            'supplier_id.exists' => 'Không tồn tại',
            'used_place.required' => 'Bắt buộc phải nhập',
            'qty.required' => 'Bắt buộc phải nhập',
            'qty.min' => 'Giá trị nhỏ nhất là 1',

            'status.required' => 'Bắt buộc phải nhập',
            'status.in' => 'Không đúng giá trị',

            'used_time.required' => 'Bắt buộc phải nhập',
            'used_time.min' => 'Giá trị nhỏ nhất là 1',
        ];
    }

}
