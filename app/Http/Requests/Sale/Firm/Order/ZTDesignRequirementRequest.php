<?php

namespace App\Http\Requests\Sale\Firm\Order;

use App\Http\Requests\BaseRequest;

class ZTDesignRequirementRequest extends BaseRequest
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
        $rules = [
            'zt_principle_order_id' => 'required',
            'status' => 'required|in:1,2',
            'attachments' => 'nullable|array|min:1',
            'attachments.*' => 'required|file|mimes:pdf,jpg,jpeg,png,zip,docx,doc,xls,xlsx|max:30240',
            'patient_note' =>  'nullable|string|max:255'
        ];
        return $rules;
    }
}
