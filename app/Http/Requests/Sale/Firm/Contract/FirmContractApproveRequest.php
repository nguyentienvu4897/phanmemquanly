<?php

namespace App\Http\Requests\Sale\Firm\Contract;

use App\Http\Requests\BaseRequest;

class FirmContractApproveRequest extends BaseRequest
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
            'discount_tndn_percent' => 'required|numeric|min:0|max:100',
            'market_cost_extra' => 'nullable|numeric|min:0',
            'department_main' => 'required|array',
            'department_main.regulation' => 'required|array',
            'department_main.commission_sale_percent' => 'required|numeric|min:0|max:100',
            'department_main.month_percent' => 'required|numeric|min:0|max:100',
            'department_main.after_commission_percent' => 'required|numeric|min:0|max:100',
            'department_main.diff_employee_percent' => 'required|numeric|min:0|max:100',
            'department_main.diff_part_percent' => 'required|numeric|min:0|max:100',
            'department_main.diff_department_percent' => 'required|numeric|min:0|max:100',
            'department_main.month_employee_percent' => 'required|numeric|min:0|max:100',
            'department_main.month_part_percent' => 'required|numeric|min:0|max:100',
            'department_main.month_department_percent' => 'required|numeric|min:0|max:100',

            'departments_support' => 'nullable|array',
            'departments_support.*.regulation' => 'required|array',
//            'departments_support.*.commission_sale_percent' => 'required|numeric|min:0|max:100',
//            'departments_support.*.month_percent' => 'required|numeric|min:0|max:100',
//            'departments_support.*.after_commission_percent' => 'required|numeric|min:0|max:100',
//            'departments_support.*.employee_percent' => 'required|numeric|min:0|max:100',
//            'departments_support.*.part_percent' => 'required|numeric|min:0|max:100',
//            'departments_support.*.department_percent' => 'required|numeric|min:0|max:100',


            'departments_support.*.commission_sale_percent' => 'required|numeric|min:0|max:100',
            'departments_support.*.month_percent' => 'required|numeric|min:0|max:100',
            'departments_support.*.after_commission_percent' => 'required|numeric|min:0|max:100',
            'departments_support.*.diff_employee_percent' => 'required|numeric|min:0|max:100',
            'departments_support.*.diff_part_percent' => 'required|numeric|min:0|max:100',
            'departments_support.*.diff_department_percent' => 'required|numeric|min:0|max:100',
            'departments_support.*.month_employee_percent' => 'required|numeric|min:0|max:100',
            'departments_support.*.month_part_percent' => 'required|numeric|min:0|max:100',
            'departments_support.*.month_department_percent' => 'required|numeric|min:0|max:100',

            'total_contract_execution_costs' => 'nullable|numeric',
            'contract_execution_costs' => 'array|array'
        ];
    }
}
