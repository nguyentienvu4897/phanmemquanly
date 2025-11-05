<?php

namespace App\Http\Requests\IncomeExpenditure\BillAdjustDeptRequests;

use App\Http\Requests\BaseRequest;
use App\Model\IncomeExpenditure\BillAdjustDeptRequest;
use App\Model\Sale\Customer;
use Illuminate\Validation\Rule;

/**
 * @property $details
 */
class BillAdjustDeptRequestChangeStatusRequest extends BaseRequest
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
     * khach khong ro 10929
     * @return array
     */
    public function rules()
    {
        return [
            'note_reject' => [Rule::requiredIf($this->status == 6)],
        ];
    }

    public function messages()
    {
        return [

        ];
    }
}
