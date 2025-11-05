<?php

namespace App\Http\Requests\Sale\Firm\Contract;

use App\Http\Requests\BaseRequest;

class FirmContractStoreRequest extends BaseRequest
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
            'type' => 'required:in:1,4',
            'firm_quotation_id' => 'required|exists:firm_quotations,id',
            'signer_id' => 'required|exists:employees,id',
            'signer_role_id' => 'required|exists:roles,id',
            'company_account_id' => 'required|exists:company_accounts,id',
            'code_input' => 'required|max:20',
            'identity_card_number' => 'required|max:255|regex:/^[\d\-]{9,}$/',
            'identity_card_place' => 'nullable|max:255',
            'identity_card_date' => 'nullable|date',
            'customer_contact_name' => 'nullable|max:255',
            'customer_contact_phone' => 'nullable|max:255',
            'contact_address' => 'nullable|max:255',
            'customer_id' => 'required|exists:customers,id',
            'template' => 'required',
            'template_print_product' => 'required',
            'contract_type_print' => 'required',

            'need_install' => 'required|in:0,1',
            'has_invoice' => 'required|in:0,1',

            'status' => 'required|in:1,2',

            'delivery_extra' => 'nullable|numeric|min:0|max:999999999999',
            'delivery_discount_percent' => 'nullable|numeric|min:0|max:100',
            'delivery_discount' => 'nullable|numeric|min:0|max:999999999999',

            'tabs' => 'nullable|array|min:1',
            'tabs.*.firm_quotation_tab_id' => 'required|exists:firm_quotation_tabs,id',
            'tabs.*.total_discount' => 'nullable|numeric|min:0',

            'tabs.*.products' => 'required_without:tabs.*.tab_combo_product|array|min:1',
            'tabs.*.products.*.firm_quotation_tab_product_id' => 'required|exists:firm_quotation_tab_products,id',
            'tabs.*.products.*.product_id' => 'required|exists:products,id',
            'tabs.*.products.*.unit_id' => 'required|exists:units,id',
            'tabs.*.products.*.price_extra' => 'nullable|numeric|min:0',

            'groups' => 'nullable|array|min:1',
            'groups.*.firm_quotation_group_id' => 'required|exists:firm_quotation_groups,id',

            'groups.*.products' => 'required|array|min:1',
            'groups.*.products.*.firm_quotation_group_product_id' => 'required|exists:firm_quotation_group_products,id',
            'groups.*.products.*.product_id' => 'required|exists:products,id',
            'groups.*.products.*.unit_id' => 'required|exists:units,id',
            'groups.*.products.*.price_extra' => 'nullable|numeric|min:0',

            'costs.*.firm_quotation_cost_id' => 'required|exists:firm_quotation_costs,id',
            'costs.*.value_extra' => 'nullable|numeric|min:0',
            'costs.*.value_discount' => 'nullable|numeric|min:0',

            'revenue_costs.*.firm_quotation_cost_id' => 'required|exists:firm_quotation_costs,id',
            'revenue_costs.*.value_extra' => 'nullable|numeric|min:0',
            'revenue_costs.*.value_discount' => 'nullable|numeric|min:0',

            'market_costs' => 'nullable|array|min:1',
            'market_costs.*.amount' => 'required|numeric|min:0|max:999999999999',

            'contract_process_payments' => 'required|array|min:1',
            'contract_process_payments.*.amount' => 'required|numeric|min:0|max:999999999999',
            'contract_process_payments.*.percent' => 'required|numeric|min:1|max:100',
            'contract_process_payments.*.addition_content' => 'nullable|string',

            'attachments' => 'nullable|array|min:1',
            'attachments.*' => 'required|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg|max:13048',
        ];
    }

    public function messages()
    {
        return [
            'code_input.required' => 'Bắt buộc phải nhập.',
            'code_input.max' => 'Số hợp đồng không được quá 20 kí tự.',
            'attachments.*.max' => 'File đính kèm không được quá 13 MB.',
            'attachments.*.mimes' => 'File đính kèm phải là file PDF, PNG, JPG, DOCX, DOC, XLS, XLSX, JPEG.',
            'attachments.*.required' => 'Bắt buộc phải đính kèm.',
        ];
    }
}
