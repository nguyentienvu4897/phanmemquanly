<?php

namespace App\Http\Requests\IncomeExpenditure\BillPayments;

use App\Http\Requests\BaseRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * @property-read $bill_payment_request_id
 * @property-read $details
 */
class BillPaymentUpdateRequest extends BaseRequest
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
            'bill_payment_request_id' => 'required|exists:bill_payment_requests,id',
            'account_has' => 'required|exists:accounts,id',
            'receiver' => 'required',

            'details' => 'required|array',
            'details.*.payment_money_approve' => [Rule::requiredIf($this->status == 3)],
            'details.*.account_dept' => 'required|exists:accounts,id'
        ];
    }

    public function messages()
    {
        return [
            'bill_payment_request_id.required' => 'Bắt buộc nhập',
            'bill_payment_request_id.exists' => 'Không tồn tại',
            'account_has.required' => 'Bắt buộc nhập',
            'account_has.exists' => 'Không tồn tại',

            'details.required' => 'Bắt buộc nhập',
            'details.array' => 'Phải là mảng',
            'details.*.payment_money_approve.required' => 'Bắt buộc nhập',
            'details.*.account_dept.required' => 'Bắt buộc nhập',
            'details.*.account_dept.exists' => 'Không tồn tại',

        ];
    }
}
