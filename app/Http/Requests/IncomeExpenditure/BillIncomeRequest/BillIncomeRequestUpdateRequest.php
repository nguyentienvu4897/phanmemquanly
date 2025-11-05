<?php

namespace App\Http\Requests\IncomeExpenditure\BillIncomeRequest;

use App\Http\Requests\BaseRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * @property $details
 */
class BillIncomeRequestUpdateRequest extends BaseRequest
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
        return [
            'type' => 'required|numeric',
            'payer' => 'required',
            'reason' => 'required',
            'type_money_id' => 'required',
            'exchange_rate' => 'required',
            'type_object' => [Rule::requiredIf($this->type == 3)],
            'note' => [Rule::requiredIf($this->status == 6)],
            'details' => 'required|array',
            'details.*.income_money_request' => 'required|numeric',
            'details.*.customer_id' => [Rule::requiredIf($this->type == 1 || $this->type_object == 1)],
            'details.*.supplier_id' => [Rule::requiredIf($this->type == 2)],
            'details.*.employee_id' => [Rule::requiredIf($this->type_object == 2)],
            'details.*.object_id' =>  [Rule::requiredIf($this->type != 3)],
        ];
    }

    public function messages()
    {
        return [
            'type_payment.required' => 'Bắt buộc nhập',
            'type_payment.numeric' => 'Phải là số',
            'type.required' => 'Bắt buộc nhập',
            'type.numeric' => 'Phải là số',
            'payer.required' => 'Bắt buộc nhập',
            'reason.required' => 'Bắt buộc nhập',
            'type_money_id.required' => 'Bắt buộc nhập',
            'exchange_rate.required' => 'Bắt buộc nhập',
            'details.required' => 'Bắt buộc nhập',
            'details.array' => 'Phải là mảng',
            'details.*.income_money_request.required' => 'Bắt buộc nhập',
            'details.*.income_money_request.numeric' => 'Phải là số',
            'details.*.customer_id.required' => 'Bắt buộc nhập',
            'details.*.customer_id.exists' => 'Không tồn tại',
            'details.*.supplier.required' => 'Bắt buộc nhập',
        ];
    }
}
