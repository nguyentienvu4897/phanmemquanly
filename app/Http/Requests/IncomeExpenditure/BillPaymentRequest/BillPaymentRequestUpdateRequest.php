<?php

namespace App\Http\Requests\IncomeExpenditure\BillPaymentRequest;

use App\Http\Requests\BaseRequest;
use App\Model\IncomeExpenditure\BillPaymentRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * @property $details
 */
class BillPaymentRequestUpdateRequest extends BaseRequest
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
            'type_payment' => 'required|numeric',
            'type' => 'required|numeric',
            'reason' => 'required',
            'type_money_id' => 'required',
            'exchange_rate' => 'required',

            'customer_id' => [Rule::requiredIf($this->type_payment == 2 && ($this->type == 2 || $this->type == 3))],
            'supplier_id' => [Rule::requiredIf($this->type_payment == 2 && $this->type == 1)],

            'account_number' => [Rule::requiredIf($this->type_payment == 2)],
            'account_name' => [Rule::requiredIf($this->type_payment == 2)],
            'bank_name' => [Rule::requiredIf($this->type_payment == 2)],

            'bank_branch' => [Rule::requiredIf($this->type_payment == 2 && $this->supplier_type != 3)],
            'bank_province_id' => [Rule::requiredIf($this->type_payment == 2 && $this->supplier_type != 3)],
            'bank_province_name' => [Rule::requiredIf($this->type_payment == 2 && $this->supplier_type != 3)],


            'bank_id' => [Rule::requiredIf($this->type_payment == 2 && $this->supplier_type == 3)],
            'swift_code' => [Rule::requiredIf($this->bank_id != null)],

            'mid_bank_id' => [Rule::requiredIf($this->type_payment == 2 && $this->supplier_type == 3)],
            'mid_account_name' => [Rule::requiredIf($this->mid_bank_id != null)],
            'mid_account_number' => [Rule::requiredIf($this->mid_bank_id != null)],
            'mid_bank_name' => [Rule::requiredIf($this->mid_bank_id != null)],
            'mid_bank_address' => [Rule::requiredIf($this->mid_bank_id != null)],

            'cost' => [Rule::requiredIf($this->type_payment == 2 && $this->supplier_type == 3)],

            'details' => 'required|array',
            'details.*.payment_money_request' => 'required|numeric',
            'details.*.customer_id' => [Rule::requiredIf($this->type_payment == 1 && $this->type != BillPaymentRequest::CHI_TRA_NHA_CUNG_CAP)],
            'details.*.supplier_id' => [Rule::requiredIf($this->type_payment == 1 && in_array($this->type, [BillPaymentRequest::CHI_TRA_LAI_KHACH_HANG, BillPaymentRequest::CHI_HOA_HONG_KHACH_HANG]) )],
            'details.*.contractable_id' => [Rule::requiredIf(($this->type == 2 || $this->type == 3) && $this->has_contract == 1)],
            'details.*.type_contract_import' => [Rule::requiredIf($this->type == 1 && $this->has_contract == 1)]
        ];
    }

    public function messages()
    {
        return [
            'type_payment.required' => 'Bắt buộc nhập',
            'type_payment.numeric' => 'Phải là số',
            'type.required' => 'Bắt buộc nhập',
            'type.numeric' => 'Phải là số',
            'reason.required' => 'Bắt buộc nhập',
            'type_money_id.required' => 'Bắt buộc nhập',
            'exchange_rate.required' => 'Bắt buộc nhập',

            'customer_id.required' => 'Bắt buộc nhập',
            'account_number.required' => 'Bắt buộc nhập',
            'account_name.required' => 'Bắt buộc nhập',
            'bank_name.required' => 'Bắt buộc nhập',
            'bank_branch.required' => 'Bắt buộc nhập',
            'bank_province_id.required' => 'Bắt buộc nhập',
            'bank_province_name.required' => 'Bắt buộc nhập',

            'bank_id.required' => 'Bắt buộc nhập',
            'bank_address.required' => 'Bắt buộc nhập',

            'mid_bank_id.required' => 'Bắt buộc nhập',
            'mid_account_name.required' => 'Bắt buộc nhập',
            'mid_account_number.required' => 'Bắt buộc nhập',
            'mid_bank_name.required' => 'Bắt buộc nhập',
            'mid_bank_address.required' => 'Bắt buộc nhập',

            'cost.required' => 'Bắt buộc nhập',

            'details.required' => 'Bắt buộc nhập',
            'details.array' => 'Phải là mảng',
            'details.*.payment_money_request.required' => 'Bắt buộc nhập',
            'details.*.payment_money_request.numeric' => 'Phải là số',
            'details.*.customer_id.required' => 'Bắt buộc nhập',
            'details.*.customer_id.exists' => 'Không tồn tại',
            'details.*.supplier_id.required' => 'Bắt buộc nhập',
            'details.*.contractable_id.required' => 'Bắt buộc nhập',

        ];
    }
}
