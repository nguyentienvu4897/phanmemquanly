<?php

namespace App\Http\Requests\Sale;

use App\Http\Requests\BaseRequest;
use App\Model\Sale\SettlementContract;
use Illuminate\Validation\Rule;

class SettlementContractApproveRequest extends BaseRequest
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
        $rules  = [
            'status' => 'required|in:4,5,6',
            'reject_note' => 'required_if:status,==,6',
            'receive_percent' => 'required_if:status,==,5|min:0|max:100',
            'tndn_extra' => 'required_with:tndn_extra_option|min:0',
            'tndn_extra_option' => [
                Rule::requiredIf($this->tndn_extra > 0)
            ],
        ];
        $object = SettlementContract::query()->find($this->id);
        if ($object->canChooseCustomerSupport1() && $object->status == 4) {
            $rules['support_customer_1'] = 'required';
        }
        if ($object->canChooseCustomerSupport2() && $object->status == 4) {
            $rules['support_customer_2'] = 'required';
        }
        return $rules;
    }
}
