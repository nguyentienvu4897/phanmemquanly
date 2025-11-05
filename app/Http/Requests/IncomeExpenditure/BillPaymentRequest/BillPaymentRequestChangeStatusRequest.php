<?php

namespace App\Http\Requests\IncomeExpenditure\BillPaymentRequest;

use App\Http\Requests\BaseRequest;
use App\Model\IncomeExpenditure\BillPaymentRequest;
use Illuminate\Validation\Rule;

/**
 * @property $details
 */
class BillPaymentRequestChangeStatusRequest extends BaseRequest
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
        $bill_payment_request = BillPaymentRequest::query()->where('id', $this->id)->first();
        return  [
            // 'note' => [Rule::requiredIf($this->status == BillPaymentRequest::STATUS_CANCEL && $bill_payment_request->status == BillPaymentRequest::STATUS_AWAITING_MANAGE_APPROVE)],
            // 'note_accountant_dept' => [Rule::requiredIf($this->status == BillPaymentRequest::STATUS_CANCEL && $bill_payment_request->status == BillPaymentRequest::STATUS_AWAITING_ACCOUNTING_DEPT_APPROVE)],
            // 'note_chief_accountant' => [Rule::requiredIf($this->status == BillPaymentRequest::STATUS_CANCEL && $bill_payment_request->status == BillPaymentRequest::STATUS_AWAITING_CHIEF_ACCOUNTANT_APPROVE)],
            // 'note_board_of_manager' => [Rule::requiredIf($this->status == BillPaymentRequest::STATUS_CANCEL && $bill_payment_request->status == BillPaymentRequest::STATUS_AWAITING_BOARD_OF_MANAGER_APPROVE)],
            // 'reject_comment' => [Rule::requiredIf($this->status == BillPaymentRequest::STATUS_CANCEL && $bill_payment_request->status == BillPaymentRequest::STATUS_AWAITING_CREATE_BILL_PAYMENT)],
            'reject_comment' => [Rule::requiredIf($this->status == BillPaymentRequest::STATUS_REJECT)],

        ];
    }

    public function messages()
    {
        return [

        ];
    }
}
