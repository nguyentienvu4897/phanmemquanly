<?php

namespace App\Http\Requests\Sale;

use App\Http\Requests\BaseRequest;

class MonthlyCommissionAccountingStoreRequest extends BaseRequest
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
            'note' => 'required',
            'status' => 'required',
            'request_ids' => 'required',
            'request_ids.*' => 'required|exists:contract_waiting_monthly_accounting,id',
        ];
    }

    public function messages()
    {
        return [
            'note.required' => 'Bắt buộc nhập',
            'status.required' => 'Bắt buộc nhập',
            'request_ids.required' => 'Bắt buộc nhập'
        ];
    }
}
