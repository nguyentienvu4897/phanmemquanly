<?php

namespace App\Http\Requests\ProjectContract;

use App\Http\Requests\BaseRequest;

class ProjectContractUpdateRequest extends BaseRequest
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
            'project_quotation_id' => 'required|exists:project_quotations,id',
            'approver_id' => 'required|exists:employees,id',
            'approver_role_id' => 'required|exists:roles,id',
            'company_account_id' => 'required|exists:company_accounts,id',
            'code_input' => 'required|max:20',
            'identity_card_number' => 'required|max:255|regex:/^[\d\-]{9,}$/',
            'identity_card_place' => 'nullable|max:255',
            'identity_card_date' => 'nullable|date',
            'customer_contact_name' => 'nullable|max:255',
            'customer_contact_phone' => 'nullable|max:255',
            'contact_address' => 'nullable|max:255',
            'customer_id' => 'required|exists:customers,id',
            'contract_type' => 'required',
            'template' => 'required',
            'template_print_product' => 'required',
//            'template_print_other' => 'required',
            'status' => 'required|in:3,7',
            'attachments' => 'required_if:status,=,7'
        ];
    }
}
