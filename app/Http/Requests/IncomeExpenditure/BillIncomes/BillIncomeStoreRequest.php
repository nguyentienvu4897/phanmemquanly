<?php

namespace App\Http\Requests\IncomeExpenditure\BillIncomes;

use App\Http\Requests\BaseRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * @property-read $bill_income_request_id
 * @property-read $details
 */
class BillIncomeStoreRequest extends BaseRequest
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
            'bill_income_request_id' => 'required|exists:bill_income_requests,id',
            'account_dept' => 'required|exists:accounts,id',
            'payer' => 'required',
            'note' => [Rule::requiredIf($this->status == 4)],
            'details' => 'required|array',
            'details.*.income_money_approve' => 'required|numeric|min:0',
            'details.*.income_money_real' => [Rule::requiredIf($this->status == 3), 'numeric', 'min:0'],
            'details.*.account_has' => 'required|exists:accounts,id'
        ];
    }

    public function messages()
    {
        return [
            'bill_income_request_id.required' => 'Bắt buộc nhập',
            'bill_income_request_id.exists' => 'Không tồn tại',
            'account_dept.required' => 'Bắt buộc nhập',
            'account_dept.note' => 'Bắt buộc nhập',
            'account_dept.exists' => 'Không tồn tại',
            'account_has.required' => 'Bắt buộc nhập',
            'account_has.exists' => 'Không tồn tại',
            'details.required' => 'Bắt buộc nhập',
            'details.array' => 'Phải là mảng',
            'details.*.income_money_approve.required' => 'Bắt buộc nhập',
            'details.*.account_has.required' => 'Bắt buộc nhập',
            'details.*.account_has.exists' => 'Không tồn tại'
        ];
    }
}
