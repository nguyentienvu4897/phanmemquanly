<?php

namespace App\Http\Requests\Order\PurchaseInvoice;

use App\Employee;
use App\Http\Requests\BaseRequest;
use App\Model\Order\PurchaseInvoice;

/**
 * @property $details
 */
class PIStoreRequest extends BaseRequest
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
            'order_summary2_id' => 'required|exists:order_summary2,id',
            'supplier_id' => 'required|exists:customers,id',
            'currency_id' => 'required',
            'pi_number' => 'required|unique:purchase_invoices,pi_number,'.$this->id.',id',
            'pi_date' => 'required',
            'buyer_id' => 'required',
            'attachments.*' => 'required|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg|max:20000',

            'products' => 'required|array',
            'products.*.guarantee' => 'required',
            'products.*.deliveries' => 'required|array',
            'products.*.deliveries.*.price' => 'required|max:999999999999|min:0|numeric',
            'products.*.deliveries.*.price_after_discount' => 'required|max:999999999999|min:0|numeric',
            'products.*.deliveries.*.customers' => 'required|array',
            'products.*.deliveries.*.customers.*.qty' => 'required|numeric',
            'products.*.deliveries.*.customers.*.method' => 'required|numeric',
            'products.*.deliveries.*.customers.*.delivery_expected_time' => 'required',
            'products.*.deliveries.*.customers.*.expected_time' => 'required',
            'products.*.deliveries.*.customers.*.expected_port' => 'required',
            'products.*.deliveries.*.customers.*.group_end_port_id' => 'required|numeric',
            'products.*.deliveries.*.customers.*.order_request2_id' => 'nullable',
            'products.*.deliveries.*.customers.*.order_request_detail2_id' => 'required_if:products.*.deliveries.*.customers.*.type,1',

            'costs' => 'nullable|array|min:0',
            'costs.*.cost_id' => 'required|exists:costs,id|distinct',
            'costs.*.root_value' => 'required|numeric|max:999999999999|min:0',
            'costs.*.discount_value' => 'nullable|numeric|max:999999999999|min:0',
            'costs.*.value' => 'nullable|numeric|max:999999999999|min:0',

            'promotions' => 'nullable|array|min:0',
            'promotions.*.product_id' => 'required|exists:products,id',
            'promotions.*.unit_id' => 'required|exists:units,id',
            'promotions.*.qty' => 'required|numeric|min:1|max:99999999',
            'promotions.*.price' => 'required|numeric|min:0|max:999999999999',
            'promotions.*.delivery_expected_time' => 'required',
            'promotions.*.expected_time' => 'required',
            'promotions.*.expected_port' => 'required',
            'promotions.*.method' => 'required',
            'promotions.*.group_end_port_id' => 'required',
			'deliveries' => 'nullable|array',
			'deliveries.*.condition_id' => 'required|exists:shipping_conditions,id',
			'deliveries.*.address' => 'required_if:deliveries.*.start_port_id,null',
			'deliveries.*.start_port_id' => 'required_if:deliveries.*.address,null',
			'deliveries.*.time' => 'required|after_or_equal:today|date',
			'deliveries.*.method' => 'required',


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
            'fast_deliveries.*.customers.*.amount' => 'required|min:0',
            'fast_deliveries.*.customers.*.products' => 'required|array',
            'fast_deliveries.*.customers.*.products.*.product_id' => 'required',
        ];
        if ($this->id) {
            $pi = PurchaseInvoice::findOrFail($this->id);
            if (!$pi->attachments) {
                $rules['attachments'] = 'required';
            }
            $rules['fast_deliveries.*.customers.*.attachment'] = 'required';
        } else {
            $rules['attachments'] = 'required';
            $rules['fast_deliveries.*.customers.*.attachment'] = 'required|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg';
        }


        return $rules;
    }

    public function messages()
    {
        return [

        ];
    }
}
