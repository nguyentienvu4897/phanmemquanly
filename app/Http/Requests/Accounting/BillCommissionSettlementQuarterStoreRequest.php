<?php

namespace App\Http\Requests\Accounting;

use App\Http\Requests\BaseRequest;
use App\Model\Accounting\BillCommissionSettlementQuarter;
use Illuminate\Validation\Rule;

/**
 * @property $details
 */
class BillCommissionSettlementQuarterStoreRequest extends BaseRequest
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

            'date_from' => 'required|date_format:d/m/Y',
            'date_to' => 'required|date_format:d/m/Y',
            'date_accounting' => 'required|date_format:d/m/Y',
            'department_id' => 'required|exists:departments,id',
            'employees' => 'required',
            'status' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'date_from.date_format' => 'Không đúng định dạng d/m/Y',
            'date_to.date_format' => 'Không đúng định dạng d/m/Y'
        ];
    }
}
