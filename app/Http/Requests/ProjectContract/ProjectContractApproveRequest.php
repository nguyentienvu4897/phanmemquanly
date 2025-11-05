<?php

namespace App\Http\Requests\ProjectContract;

use App\Http\Requests\BaseRequest;

class ProjectContractApproveRequest extends BaseRequest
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
            'comment' => 'required_if:status,4',
            'status' => 'in:4,6'
        ];
    }
}
