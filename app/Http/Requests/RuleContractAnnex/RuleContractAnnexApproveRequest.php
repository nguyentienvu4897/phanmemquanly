<?php

namespace App\Http\Requests\RuleContractAnnex;

use App\Http\Requests\BaseRequest;

class RuleContractAnnexApproveRequest extends BaseRequest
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
            'status' => 'required|in:1,3',
            'comment' => 'required_if:status,==,3'
        ];
    }
}
