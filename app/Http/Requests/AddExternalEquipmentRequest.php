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
class AddExternalEquipmentRequest extends BaseRequest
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
            'product_id' => 'required|exists:products,id',
            'addSerials.*.serial' => 'required',
            'qty' => 'required|integer|min:1',
        ];

        if($this->get('product_no_sale') == 'true') {
            $rules['product_no_sale_name'] = 'required';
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
