<?php

namespace App\Http\Requests\Order\InlandPurchaseInvoice;

use App\Employee;
use App\Http\Requests\BaseRequest;
use App\Model\Order\InlandPurchaseInvoice;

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
            'inland_order_summary_new_id' => 'required|exists:inland_order_summary_news,id',
            'supplier_id' => 'required|exists:customers,id',
            'pi_number' => 'required|unique:inland_purchase_invoices,pi_number,'.$this->id.',id',
            'pi_date' => 'required',
            'buyer_id' => 'required',
            'type' => 'required|in:1,2',
            'attachments.*' => 'nullable|array',
            'attachments.*' => 'required|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg|max:20000',
            'products' => 'required|array',
            'products.*.guarantee' => 'required',
            'products.*.deliveries' => 'required|array',
            'products.*.deliveries.*.price' => 'required|max:999999999999|min:0|numeric',
            'products.*.deliveries.*.price_after_discount' => 'required|max:999999999999|min:0|numeric',
            'products.*.deliveries.*.customers' => 'required|array',
            'products.*.deliveries.*.customers.*.qty' => 'required|numeric',
            'products.*.deliveries.*.customers.*.delivery_expected_time' => 'required',
            'products.*.deliveries.*.customers.*.expected_time' => 'required',
            'products.*.deliveries.*.customers.*.inland_order_request_new_id' => 'nullable',
            'products.*.deliveries.*.customers.*.inland_order_request_new_detail_id' => 'required_if:products.*.deliveries.*.customers.*.type,1',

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
			'deliveries' => 'nullable|array',
			'deliveries.*.address' => 'required',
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
            'fast_deliveries.*.customers.*.amount' => 'required',
            'fast_deliveries.*.customers.*.attachment' => 'required',
            'fast_deliveries.*.customers.*.products' => 'required|array',
            'fast_deliveries.*.customers.*.products.*.product_id' => 'required',
        ];

        return $rules;
    }

    public function messages()
    {
        return [
            'buyer_id.required' => 'Nhà cung cấp chưa được cài đặt người Phụ trách mua hàng',
        ];
    }
}
