<?php

namespace App\Http\Requests\IncomeExpenditure\BillAdjustDept;

use App\Http\Requests\BaseRequest;
use Illuminate\Foundation\Http\FormRequest;

/**
 * @property $details
 */
class BillAdjustDeptUpdateRequest extends BaseRequest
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
            'bill_adjust_dept_request_id' => 'nullable|exists:bill_adjust_dept_requests,id',
            'note' => 'required',
            'type_money_id' => 'required',
            'exchange_rate' => 'required',

            'details' => 'required|array',
            'details.*.customer_id' => 'required|exists:customers,id',
            'details.*.contract_id' => 'required|exists:contracts,id',
            'details.*.money_value' => 'required',
        ];
    }

    /**
     * @return string[]
     */
    public function messages()
    {
        return [
            'bill_adjust_dept_request_id.exists' => 'Không tồn tại',
            'note.required' => 'Bắt buộc nhập',
            'type_money_id.required' => 'Bắt buộc nhập',
            'exchange_rate.required' => 'Bắt buộc nhập',

            'details.required' => 'Bắt buộc nhập',
            'details.array' => 'Phải là mảng',

            'details.*.customer_id.required' => 'Bắt buộc nhập',
            'details.*.customer_id.exists' => 'Không tồn tại',
            'details.*.contract_id.required' => 'Bắt buộc nhập',
            'details.*.contract_id.exists' => 'Không tồn tại',
            'details.*.money_value.required' => 'Bắt buộc nhập',
        ];
    }
}
