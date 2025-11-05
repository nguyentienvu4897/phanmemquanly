<?php

namespace App\Http\Requests\Sale;

use App\Http\Requests\BaseRequest;

class SettlementContractChangeApproverRequest extends BaseRequest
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
            'note' => 'required',

        ];
    }

    public function messages()
    {
        return [
            'approver_id.required' => 'Vui lòng chọn người chuyển duyệt',
            'note.required' => 'Vui lòng nhập ghi chú'
        ];
    }
}
