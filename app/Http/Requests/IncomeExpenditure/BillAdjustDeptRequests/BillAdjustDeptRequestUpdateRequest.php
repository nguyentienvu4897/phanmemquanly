<?php

namespace App\Http\Requests\IncomeExpenditure\BillAdjustDeptRequests;

use App\Http\Requests\BaseRequest;
use Illuminate\Foundation\Http\FormRequest;

/**
 * @property $details
 */
class BillAdjustDeptRequestUpdateRequest extends BaseRequest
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
            'bill_income_report_id' => 'nullable|exists:bill_income_reports,id',
            'note' => 'required',
            'details' => 'required|array',

            'details.*.customer_old_id' => 'required|exists:customers,id',
            'details.*.contract_old_id' => 'required|exists:contracts,id',
            'details.*.money_old' => 'required',

            'details.*.customer_new_id' => 'required|exists:customers,id',
            'details.*.contract_new_id' => 'required|exists:contracts,id',
            'details.*.money_new' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'bill_income_report_id.exists' => 'Không tồn tại',
            'note.required' => 'Bắt buộc nhập',
            'details.required' => 'Bắt buộc nhập',
            'details.array' => 'Phải là mảng',

            'details.*.customer_old_id.required' => 'Bắt buộc nhập',
            'details.*.customer_old_id.exists' => 'Không tồn tại',
            'details.*.contract_old_id.required' => 'Bắt buộc nhập',
            'details.*.contract_old_id.exists' => 'Không tồn tại',
            'details.*.money_old.required' => 'Bắt buộc nhập',

            'details.*.customer_new_id.required' => 'Bắt buộc nhập',
            'details.*.customer_new_id.exists' => 'Không tồn tại',
            'details.*.contract_new_id.required' => 'Bắt buộc nhập',
            'details.*.contract_new_id.exists' => 'Không tồn tại',
            'details.*.money_new.required' => 'Bắt buộc nhập',
        ];
    }
}
