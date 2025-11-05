<?php

namespace App\Http\Requests\Order\InlandPurchaseInvoice;

use App\Employee;
use App\Http\Requests\BaseRequest;

/**
 * @property $details
 */
class PIApproveRequest extends BaseRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = [
            'status' => 'required|in:1,3',
        ];
        if ($this->status == 3) {
            $rules = array_merge($rules, [
                'approver_comment' => 'required',
            ]);
        } else {
            $rules = array_merge($rules, [
                'products' => 'required|array',
                'products.*.guarantee' => 'required',
                'products.*.deliveries' => 'required|array',
                'products.*.deliveries.*.price' => 'required|max:999999999999|min:0|numeric',
                'products.*.deliveries.*.price_after_discount' => 'required|max:999999999999|min:0|numeric',
                'products.*.deliveries.*.customers' => 'required|array',
                'products.*.deliveries.*.customers.*.qty' => 'required|numeric',
                'products.*.deliveries.*.customers.*.delivery_expected_time' => 'required',
                'products.*.deliveries.*.customers.*.expected_time' => 'required',

                'costs' => 'nullable|array|min:0',
                'costs.*.cost_id' => 'required|exists:costs,id|distinct',
                'costs.*.value' => 'required|numeric|max:999999999999',

                'promotions' => 'nullable|array|min:0',
                'promotions.*.product_id' => 'required|exists:products,id',
                'promotions.*.unit_id' => 'required|exists:units,id',
                'promotions.*.qty' => 'required|numeric|min:1|max:99999999',
                'promotions.*.price' => 'required|numeric|min:0|max:999999999999',
                'deliveries' => 'nullable|array',
                'deliveries.*.address' => 'required_if:deliveries.*.start_port_id,null',
                'deliveries.*.time' => 'required|after_or_equal:today|date',

                'payments' => 'required|array|min:1',
                'payments.*.percent' => 'required|numeric|min:0|max:100',
                'payments.*.amount' => 'required|numeric|min:0|max:999999999999',
                'payments.*.payment_method' => 'required',
                'payments.*.payment_time' => 'required',
                'payments.*.note' => 'nullable|max:255',

                'fast_deliveries' => 'nullable|array',
                'fast_deliveries.*.employee_id' => 'required',
                'fast_deliveries.*.customers' => 'required|array',
                'fast_deliveries.*.customers.*.customer_id' => 'required|exists:customers,id',
                'fast_deliveries.*.customers.*.products' => 'required|array',
                'fast_deliveries.*.customers.*.products.*.product_id' => 'required',
            ]);
        }

        return $rules;
    }

    public function messages()
    {
        return [

        ];
    }
}
