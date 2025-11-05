<?php

namespace App\Http\Requests\IncomeExpenditure\BillPaymentAuthorizations;

use App\Http\Requests\BaseRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * @property-read $bill_payment_request_id
 * @property-read $details
 */
class BillPaymentAuthorizationStoreRequest extends BaseRequest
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
            'account_has' => 'required|exists:accounts,id',
            'receiver' => 'required',
            'account_from' => 'required',
            'bank_from_name' => 'required',
            'bank_from' => 'required',
            'date_accounting' => 'required|after_or_equal:today'
        ];
        if ($this->type == 6) {
            $rules = array_merge($rules, [
                'details' => 'required|array',
                'details.*.account_dept' => 'required|exists:accounts,id',
            ]);
        } else {
            $rules = array_merge($rules, [
                'account_dept' => 'required|exists:accounts,id',
            ]);

        }
        if ($this->type == 1 || $this->type == 2 || $this->type == 3) {
            $rules = array_merge($rules, [
                'bill_payment_request_id' => 'required|exists:bill_payment_requests,id',
                'account_dept' => 'required|exists:accounts,id',
                'source_money' => 'required',
                'note' => [Rule::requiredIf($this->status == 4)],
                'details' => 'required|array',
                'details.*.payment_money_request' => 'required',
                'details.*.payment_money_approve' => 'required|numeric|min:1',
            ]);
        }
        if ($this->type == 4) {
            $rules = array_merge($rules, [
                'type_payment' => 'required',
                'type_money_id' => 'required',
                'exchange_rate' => 'required',
                'reason' => 'required',
                'details' => 'required|array',
                'details.*.account_dept' => 'required|exists:accounts,id',
                'details.*.payment_diff_employee' => 'required|numeric',
                'details.*.payment_commission_month' => 'required|numeric',
                'details.*.payment_commission_quarter' => 'required|numeric',
                'details.*.payment_commission_bonus_quarter' => 'required|numeric',
            ]);
        }
        if ($this->type_money_id != 1) {
            $rules = array_merge($rules, [
                'exchange_rate' => [
                    'required',
                    'numeric',
                    function ($attribute, $value, $fail) {
                        if (!is_numeric($value) || $value <= 0) {
                            $fail('Nhập số lớn hơn 0');
                        }
                    }
                ],
            ]);
        }

        return $rules;

    }

    public function messages()
    {
        return [
            'bill_payment_request_id.required' => 'Bắt buộc nhập',
            'bill_payment_request_id.exists' => 'Không tồn tại',
            'account_has.required' => 'Bắt buộc nhập',
            'account_has.exists' => 'Không tồn tại',
            'account_dept.required' => 'Bắt buộc nhập',
            'account_dept.exists' => 'Không tồn tại',
            'receiver.required' => 'Bắt buộc nhập',
            'account_from.required' => 'Bắt buộc nhập',
            'bank_from_name.required' => 'Bắt buộc nhập',
            'source_money.required' => 'Bắt buộc nhập',
            'note.required' => 'Bắt buộc nhập',
            'details.required' => 'Bắt buộc nhập',
            'details.array' => 'Phải là mảng',
            'details.*.payment_money_request.required' => 'Bắt buộc nhập',
        ];
    }
}
