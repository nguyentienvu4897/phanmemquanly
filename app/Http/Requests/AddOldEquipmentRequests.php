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
class AddOldEquipmentRequests extends BaseRequest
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
        $product_id = $this->product_id;
        $customer_id = $this->customer_id;
        $rules = [
            'product_id' => [
                'required',
                'exists:products,id',
                Rule::unique('equipments_old')->where(function ($query) use($product_id, $customer_id) {
                    return $query->where('product_id', $product_id)->where('customer_id', $customer_id);
                })
            ],
            'qty' => 'required|integer|min:1',
            'used_place' => 'required|string',
        ];
        if ($this->get('type_service')) {
            $rules['customer_service'] = 'required';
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
            'used_place.required' => 'Bắt buộc phải nhập',
            'qty.required' => 'Bắt buộc phải nhập',
            'qty.min' => 'Giá trị nhỏ nhất là 1',
        ];
    }

}
