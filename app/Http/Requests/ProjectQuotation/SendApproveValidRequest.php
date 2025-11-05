<?php

namespace App\Http\Requests\ProjectQuotation;

use App\Http\Requests\BaseRequest;

class SendApproveValidRequest extends BaseRequest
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
            'valid_approver_id' => 'required|exists:employees,id',
            'attachments' => 'nullable|array',
            'attachments.*' => 'mimetypes:application/pdf|max:20000',
        ];
    }
}
