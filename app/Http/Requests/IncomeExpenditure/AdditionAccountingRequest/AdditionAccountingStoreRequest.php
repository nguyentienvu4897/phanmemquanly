<?php

namespace App\Http\Requests\IncomeExpenditure\AdditionAccountingRequest;

use App\Http\Requests\BaseRequest;
use App\Model\IncomeExpenditure\AdditionAccountingRequest;
use Illuminate\Validation\Rule;

/**
 * @property-read $bill_payment_request_id
 * @property-read $details
 */
class AdditionAccountingStoreRequest extends BaseRequest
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
            'type' => 'required',
            'firm_warranty_confirm_id' => 'required_if:type,1',
            'attachments.*' => 'required|file|mimes:pdf,jpg,png,jpeg,docx,xls,xlsx',
            'inventory_discrepancy_handling_import_id' => 'required_if:type,5',
        ];

        if ($this->type == 2 || $this->type == 6) {
            $rules = array_merge ([
                'details' => 'required|array',
                'details.*.objectable_id' => 'required',
                'details.*.contractable_id' => 'required',
                'details.*.money' => 'required|numeric|min:1',
                'details.*.note' => 'required'
            ], $rules);
        }

        if ($this->type != 2 && $this->type != 6) {
            $rules = array_merge ([
                'money' => 'required|numeric|min:1',
                'note' => 'required',
            ], $rules);
        }

        if ($this->type == 4) {
            $rules = array_merge ([
                'supplier_id' => 'required_if:object_type,1',
                'customer_id' => 'required_if:object_type,2',
            ], $rules);
        }

        if ($this->type == 5) {
            $rules = array_merge ([
                'supplier_id' => 'required',
            ], $rules);
        }

        if ($this->id) {
            $object = AdditionAccountingRequest::query()->find($this->id);
            if (!$object->attachments) {
                $rules['attachments'] = 'required|array|min:1';
            } else {
                $rules['attachments'] = 'nullable|array|min:1';
            }
        } else {
            $rules['attachments'] = 'required|array|min:1';
        }


        return $rules;
    }

    public function messages()
    {
        return [

        ];
    }
}
