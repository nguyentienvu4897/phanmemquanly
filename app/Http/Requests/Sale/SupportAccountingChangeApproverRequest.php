<?php

namespace App\Http\Requests\Sale;

use App\Http\Requests\BaseRequest;

class SupportAccountingChangeApproverRequest extends BaseRequest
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
            'approver_id' => 'required|exists:employees,id',
            'role_id' => 'nullable|exists:roles,id',
            'note' => 'required',
            'market_development_percent' => 'required|numeric|min:0|max:100',
            'market_development_cost' => 'required|numeric|min:0|max:999999999',
            'commission_get_percent' => 'required|numeric|min:0|max:100',
            'commission_get' => 'required|numeric|min:0|max:999999999',
            'total_commission_get' => 'required|numeric|min:0|max:999999999',
            'tndn_tax' => 'required|numeric|min:0|max:100',
            'cptt_tax' => 'required|numeric|min:0|max:100',
//            'month_percent_request' => 'required|numeric|min:0|max:100',
//            'after_commission_percent_request' => 'required|numeric|min:0|max:100'

        ];
    }

    public function messages()
    {
        return [
            'month_percent_request.required' => 'Vui lòng nhập đề xuất % Thưởng năng suất theo tháng',
            'after_commission_percent_request.required' => 'Vui lòng nhập đề xuất % Thưởng năng suất sau quyết toán',
        ];
    }
}
