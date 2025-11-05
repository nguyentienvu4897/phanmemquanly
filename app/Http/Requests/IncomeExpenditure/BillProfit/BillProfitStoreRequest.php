<?php

namespace App\Http\Requests\IncomeExpenditure\BillProfit;

use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;

/**
 * @property $details
 */
class BillProfitStoreRequest extends BaseRequest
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
            'customer_id' => 'required',
            'employee_id' => 'required',
            'date_accounting' => 'required',
            'account_dept' => 'required',
            'to_date' => 'required',
            'interest_rate' => 'required|numeric|max:100',
            'type_calculate_interest' => 'required',
            'details' => 'required|array'
        ];
    }

    public function messages()
    {
        return [

        ];
    }
}
