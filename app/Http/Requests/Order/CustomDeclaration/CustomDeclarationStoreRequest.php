<?php

namespace App\Http\Requests\Order\CustomDeclaration;

use App\Employee;
use App\Http\Requests\BaseRequest;
use App\Model\Order\Invoice2;
use App\Model\Order\PurchaseInvoice;
use App\Model\Warehouse\CustomDeclaration;

/**
 * @property $details
 */
class CustomDeclarationStoreRequest extends BaseRequest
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
            'invoice2_id' => 'required|exists:invoice2,id',
        ];
        if ($this->id) {
            $rules['numbers'] = 'required|unique:custom_declarations,numbers,'.$this->id;
        } else {
            $rules['numbers'] = 'required|unique:custom_declarations,numbers';
        }
        if ($this->status == 2 || $this->status == 7) {
            $rules = [
                'invoice2_id' => 'required|exists:invoice2,id',
                'date' => 'required|date',
                'status' => 'required|in:1,2,7',
                'revenue_unit_id' => 'required',
                'treasury_id' => 'required',
                'import_export_type_id' => "required",
                'exchange_rate' => 'required|numeric|min:0|not_in:0',
                'sum_supplier_cost' => 'required|numeric|min:0',
                'sum_foreign_cost_with_tax' => 'required|numeric|min:0',
                'note' => 'nullable|max:255',
                'currency_id' => 'required',
                'products' => 'required|array|min:1',
                'products.*.unit_id' => 'required|exists:units,id',
                'products.*.product_id' => 'required|exists:products,id',
                'attachments' => 'nullable|array|min:1',
                'attachments.*' => 'required|file|max:20000|mimes:pdf,jpg,png,jpeg,docx,xls,xlsx',
                'foreign_costs' => 'nullable|array|min:0',
                'foreign_costs.*.supplier_id' => 'required|exists:customers,id',
                'foreign_costs.*.cost_id' => 'required|exists:costs,id|distinct',
                'foreign_costs.*.amount' => 'required|numeric|min:0|max:999999999999',
                'foreign_costs.*.amount_exchange' => 'required|numeric|min:0|max:999999999999',
                'foreign_costs.*.currency_id' => 'required',
                'foreign_costs.*.exchange_rate' => 'required|numeric|min:0',
                'date' => 'required',
                'number_first' => 'required',
            ];

            if ($this->id) {
                $object = CustomDeclaration::findOrFail($this->id);
                if (!$object->attachments) {
                    $rules['attachments'] = 'required';
                }
                foreach ($object->foreign_costs as $key => $cost) {
                    if (!$cost->attachment) {
                        $rules['foreign_costs.'.$key.'.attachment'] = 'required|file|max:8000|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg';
                    }
                }
                $rules['numbers'] = 'required|unique:custom_declarations,numbers,'.$this->id;
            } else {
                $rules['numbers'] = 'required|unique:custom_declarations,numbers';
                $invoice2 = Invoice2::query()->find($this->invoice2_id);
                if (!$invoice2->attachments) {
                    $rules['attachments'] = 'required';
                }
                $rules['foreign_costs.*.attachment'] = 'required|file|max:8000|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg';
            }
        }


        return $rules;
    }

    public function messages()
    {
        return [

        ];
    }

    protected function prepareForValidation()
    {
        // Thay đổi dữ liệu trước khi chúng được xử lý bởi rules
        $this->merge([
            'products' => json_decode($this->input('products'), true),
        ]);
    }
}
