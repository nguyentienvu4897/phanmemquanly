<?php

namespace App\Http\Requests\IncomeExpenditure\BillProfit;

use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;

/**
 * @property $details
 */
class CalculateInterestRequest extends BaseRequest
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
            'customer_id' => 'required|exists:customers,id',
            'employee_id' => 'required|exists:employees,id',
            'to_date' => 'required|date_format:d/m/Y',
            'interest_rate' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'to_date.date_format' => 'Không đúng định dạng d/m/Y'
        ];
    }
}
