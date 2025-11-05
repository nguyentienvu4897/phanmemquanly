<?php

namespace App\Http\Requests\Sale\Firm\Contract;

use App\Http\Requests\BaseRequest;

class ZTPrincipleContractUpdateRequest extends BaseRequest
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
            'contract_type_print' => 'required',
            'template' => 'required',
            'template_print_product' => 'required',

            'status' => 'required|in:1,2',

            'delivery_extra' => 'nullable|numeric|min:0|max:999999999999',
            'delivery_discount_percent' => 'nullable|numeric|min:0|max:100',
            'delivery_discount' => 'nullable|numeric|min:0|max:999999999999',

            'tabs' => 'required|array|min:1',
            'tabs.*.firm_quotation_tab_id' => 'required|exists:firm_quotation_tabs,id',

            'tabs.*.products' => 'required_without:tabs.*.tab_combo_product|array|min:1',
            'tabs.*.products.*.firm_quotation_tab_product_id' => 'required|exists:firm_quotation_tab_products,id',
            'tabs.*.products.*.product_id' => 'required|exists:products,id',
            'tabs.*.products.*.unit_id' => 'required|exists:units,id',
            'tabs.*.products.*.allocated_price' => 'required|numeric|min:0',

            'groups' => 'required|array|min:1',
            'groups.*.firm_quotation_group_id' => 'required|exists:firm_quotation_groups,id',

            'groups.*.products' => 'required|array|min:1',
            'groups.*.products.*.firm_quotation_group_product_id' => 'required|exists:firm_quotation_group_products,id',
            'groups.*.products.*.product_id' => 'required|exists:products,id',
            'groups.*.products.*.unit_id' => 'required|exists:units,id',
            'groups.*.products.*.price_extra' => 'nullable|numeric|min:0',

            'revenue_costs.*.firm_quotation_cost_id' => 'required|exists:firm_quotation_costs,id',
            'revenue_costs.*.allocated_price' => 'required|numeric|min:0',

            'collaborators' => 'nullable|array|min:1',
            'collaborators.*.collaborator_employee_id' => [
                'required',
                'exists:employees,id',
                function ($attribute, $value, $fail) {
                    $ids = array_column(request('collaborators'), 'collaborator_employee_id');

                    // Tìm các giá trị bị trùng
                    $duplicateIds = array_diff_assoc($ids, array_unique($ids));

                    // Kiểm tra nếu ID hiện tại nằm trong danh sách trùng
                    if (in_array($value, $duplicateIds)) {
                        $fail('Cộng tác viên không được trùng lặp.');
                    }
                },
            ],

            'market_costs' => 'nullable|array|min:1',
            'market_costs.*.amount' => 'required|numeric|min:0|max:999999999999',
            'until_date' => 'required|date|after:today',
            'credit_limit' => 'nullable|numeric|min:0|max:999999999999',
            'payment_method' => 'required|in:1,2,3,4',
            'payment_method_content' => 'required',
            'payment_slow_limit' => 'nullable|required_if:payment_method,2|numeric|min:0',
            'duration_payment_day' => 'nullable|required_if:payment_method,1,2,4|numeric|min:0|max:31',
            'attachments' => 'nullable|array|min:1',
            'attachments.*' => 'required|file|mimes:pdf,jpg,jpeg,png,zip,docx,doc,xls,xlsx|max:30240'
        ];
    }

    public function messages()
    {
        return [
            'attachments.array' => 'Phải là dạng một tệp file',
            'attachments.file' => 'Phải là file',
            'attachments.mimes' => 'Sai định dạng file quy định',
            'attachments.max' => 'Vượt quá giới hạn dung lượng',
        ];
    }
}
