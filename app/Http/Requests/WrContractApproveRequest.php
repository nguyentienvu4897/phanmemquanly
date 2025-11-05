<?php

namespace App\Http\Requests;

use App\Http\Requests\BaseRequest;

class WrContractApproveRequest extends BaseRequest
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
            'approver_id' => 'nullable|exists:employees,id',
            'note' => 'nullable|string',
            'source_of_capital' => 'nullable',

            'department_main' => 'required|array',
            'department_main.regulation' => 'required|array',
            'department_main.commission_sale_percent' => 'required|numeric|min:0|max:100',
            'department_main.month_percent' => 'required|numeric|min:0|max:100',
            'department_main.after_commission_percent' => 'required|numeric|min:0|max:100',
            'department_main.diff_employee_percent' => 'required|numeric|min:0|max:100',
            'department_main.diff_part_lead_percent' => 'required|numeric|min:0|max:100',
            'department_main.diff_department_lead_percent' => 'required|numeric|min:0|max:100',

            'department_main.month_employee_percent' => 'required|numeric|min:0|max:100',
            'department_main.month_part_lead_percent' => 'required|numeric|min:0|max:100',
            'department_main.month_department_lead_percent' => 'required|numeric|min:0|max:100',


            'total_contract_execution_costs' => 'nullable|numeric|min:0',
            'contract_execution_costs' => 'array|array'
        ];
    }
}
