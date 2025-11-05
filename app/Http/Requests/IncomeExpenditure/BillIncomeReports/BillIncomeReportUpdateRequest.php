<?php

namespace App\Http\Requests\IncomeExpenditure\BillIncomeReports;

use App\Http\Requests\BaseRequest;
use Illuminate\Foundation\Http\FormRequest;

/**
 * @property $details
 */
class BillIncomeReportUpdateRequest extends BaseRequest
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
            'reason' => 'required',
            'type_money_id' => 'required',
            'account_dept' => 'required|exists:accounts,id',
            'exchange_rate' => 'required',
            'date_accounting' => 'required|date_format:d/m/Y',
            'details' => 'required|array',
            'details.*.money' => 'required|numeric',
            'details.*.note' => 'required',
            'details.*.account_has' => 'required|exists:accounts,id'
        ];
    }

    public function messages()
    {
        return [
            'customer_id.required' => 'Bắt buộc chọn',
            'customer_id.exists' => 'Không tồn tại',
            'type.required' => 'Bắt buộc nhập',
            'type.numeric' => 'Phải là số',
            'payer.required' => 'Bắt buộc nhập',
            'reason.required' => 'Bắt buộc nhập',
            'type_money_id.required' => 'Bắt buộc nhập',
            'exchange_rate.required' => 'Bắt buộc nhập',
            'account_dept.required' => 'Bắt buộc chọn',
            'account_dept.exists' => 'Không tồn tại',
            'date_accounting.required' => 'Bắt buộc nhập',
            'date_accounting.date_format' => 'Không đúng định dạng',
            'details.required' => 'Bắt buộc nhập',
            'details.array' => 'Phải là mảng',
            'details.*.note.required' => 'Bắt buộc nhập',
            'details.*.money.required' => 'Bắt buộc nhập',
            'details.*.money.numeric' => 'Phải là số',
            'details.*.account_has.required' => 'Bắt buộc nhập',
            'details.*.account_has.exists' => 'Không tồn tại'
        ];
    }
}
