<?php

namespace App\Http\Requests\Accounting;

use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;

/**
 * @property $details
 */
class ContractSettlementRequest extends BaseRequest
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
            'type' => 'required',
            'date_to' => 'required|date_format:d/m/Y',
        ];
    }

    public function messages()
    {
        return [
            'type.required' => 'Chọn đối tượng lấy doanh số theo',
            'date_to.date_format' => 'Không đúng định dạng d/m/Y'
        ];
    }
}
