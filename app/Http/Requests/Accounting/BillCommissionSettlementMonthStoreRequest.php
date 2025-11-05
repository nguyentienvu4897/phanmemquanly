<?php

namespace App\Http\Requests\Accounting;

use App\Http\Requests\BaseRequest;
use App\Model\Accounting\BillCommissionSettlementQuarter;
use Illuminate\Validation\Rule;

/**
 * @property $details
 */
class BillCommissionSettlementMonthStoreRequest extends BaseRequest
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
            'date_to' => 'required',
            'date_accounting' => 'required',
            'department_settlement_id' => 'required|exists:departments,id',
            'status' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'date_from.date_format' => 'Không đúng định dạng Y-m-d',
            'date_to.date_format' => 'Không đúng định dạng Y-m-d',
        ];
    }
}
