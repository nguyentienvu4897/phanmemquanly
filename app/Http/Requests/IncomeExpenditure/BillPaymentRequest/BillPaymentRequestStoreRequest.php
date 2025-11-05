<?php

namespace App\Http\Requests\IncomeExpenditure\BillPaymentRequest;

use App\Http\Requests\BaseRequest;
use App\Model\IncomeExpenditure\BillPaymentRequest;
use Illuminate\Validation\Rule;

/**
 * @property $details
 */
class BillPaymentRequestStoreRequest extends BaseRequest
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
        $bill_payment_request = BillPaymentRequest::query()->where('id', $this->id)->first();

        $type_supplier_has_contract = $this->type == 1 && $this->has_contract == 1;

        $type_supplier = $this->type == 1 || ($this->type == 10 && $this->type_object == 3);

        $type_supplier_cash = $type_supplier && $this->type_payment == 1;

        $type_supplier_transfer = $type_supplier && $this->type_payment == 2;

        $type_supplier_transfer_foreign = $this->type == 1 && $this->type_payment == 2 && $this->supplier_type == 3;

        $type_supplier_transfer_inland = $this->type == 1 && $this->type_payment == 2 && $this->supplier_type && $this->supplier_type != 3;

        $type_customer = $this->type == 2 || $this->type == 3 || ($this->type == 10 && $this->type_object == 1) ;

        $type_customer_has_contract = $this->type == 2 || $this->type == 3;

        $type_customer_cash = $type_customer && $this->type_payment == 1;

        $type_customer_transfer = $type_customer && $this->type_payment == 2;

        $type_employee = $this->type == 10 && $this->type_object == 2;

        $type_employee_cash = $type_employee && $this->type_payment == 1;

        $type_employee_transfer = $type_employee && $this->type_payment == 2;

        $type_employee_has_contract = $this->type == 6;

        $type_employee_has_contract_transfer = $type_employee_has_contract && $this->type_payment == 2;

        $type_delivery = $this->type == 12;

        $type_delivery_transfer = $type_delivery && $this->type_payment == 2;

        $rules =  [
            'type_payment' => 'required|numeric',
            'type' => 'required|numeric',
            'reason' => 'required',
            'note' => [Rule::requiredIf($this->status == BillPaymentRequest::STATUS_CANCEL && $bill_payment_request->status == BillPaymentRequest::STATUS_AWAITING_MANAGE_APPROVE)],
            'note_accountant_dept' => [Rule::requiredIf($this->status == BillPaymentRequest::STATUS_CANCEL && $bill_payment_request->status == BillPaymentRequest::STATUS_AWAITING_ACCOUNTING_DEPT_APPROVE)],
            'note_chief_accountant' => [Rule::requiredIf($this->status == BillPaymentRequest::STATUS_CANCEL && $bill_payment_request->status == BillPaymentRequest::STATUS_AWAITING_CHIEF_ACCOUNTANT_APPROVE)],
            'note_board_of_manager' => [Rule::requiredIf($this->status == BillPaymentRequest::STATUS_CANCEL && $bill_payment_request->status == BillPaymentRequest::STATUS_AWAITING_BOARD_OF_MANAGER_APPROVE)],
            'type_money_id' => 'required',
            'exchange_rate' => 'required',
            'type_object' => [Rule::requiredIf($this->type == 10)],
            'to_date' => [Rule::requiredIf($type_delivery == true)],

            'customer_id' => [Rule::requiredIf($type_customer_transfer == true)],
            'supplier_id' => [Rule::requiredIf($type_supplier_transfer == true || $type_delivery == true)],

            'account_number' => [Rule::requiredIf($type_supplier_transfer_inland == true || $type_customer_transfer == true || $type_employee_transfer == true || $type_supplier_transfer_foreign == true || $type_employee_has_contract_transfer == true || $type_delivery_transfer == true )],
            'account_name' => [Rule::requiredIf($type_supplier_transfer_inland == true || $type_customer_transfer == true || $type_employee_transfer == true || $type_supplier_transfer_foreign == true || $type_employee_has_contract_transfer == true || $type_delivery_transfer == true)],
            'bank_name' => [Rule::requiredIf($type_supplier_transfer_inland == true || $type_customer_transfer == true || $type_employee_transfer == true || $type_supplier_transfer_foreign == true || $type_employee_has_contract_transfer == true || $type_delivery_transfer == true)],

            'bank_branch' => [Rule::requiredIf($type_supplier_transfer_inland == true || $type_customer_transfer == true || $type_employee_transfer == true || $type_employee_has_contract_transfer == true || $type_delivery_transfer == true)],
            'bank_province_id' => [Rule::requiredIf($type_supplier_transfer_inland == true || $type_customer_transfer == true || $type_employee_transfer == true || $type_employee_has_contract_transfer == true || $type_delivery_transfer == true)],
            'bank_province_name' => [Rule::requiredIf($type_supplier_transfer_inland == true || $type_customer_transfer == true || $type_employee_transfer == true || $type_employee_has_contract_transfer == true || $type_delivery_transfer == true)],


            'bank_id' => [Rule::requiredIf($type_supplier_transfer_foreign == true)],
            'swift_code' => [Rule::requiredIf($type_supplier_transfer_foreign == true)],
//
            // 'mid_bank_id' => [Rule::requiredIf($type_supplier_transfer_foreign == true)],
            // 'mid_account_name' => [Rule::requiredIf($type_supplier_transfer_foreign == true)],
            // 'mid_account_number' => [Rule::requiredIf($type_supplier_transfer_foreign == true)],
            // 'mid_bank_name' => [Rule::requiredIf($type_supplier_transfer_foreign == true)],
            // 'mid_bank_address' => [Rule::requiredIf($type_supplier_transfer_foreign == true)],

            'cost' => [Rule::requiredIf($type_supplier_transfer_foreign == true)],

            'details' => 'required|array',
            'details.*.customer_id' => [Rule::requiredIf($type_customer_cash == true)],
            'details.*.supplier_id' => [Rule::requiredIf($type_supplier_cash == true)],
            'details.*.employee_id' => [Rule::requiredIf($type_employee_cash == true )],
            'details.*.contractable_id' => [Rule::requiredIf($type_supplier_has_contract == true || $type_customer_has_contract == true || $type_employee_has_contract == true)],
            'details.*.product_export_requests' => 'array',
            'attachments.*' => 'required|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg,zip|max:20000',
        ];

        if (($bill_payment_request && $bill_payment_request->attachments) || $this->mode == 'show' || $this->type != 1) {
            $rules['attachments'] = 'nullable|array|min:1';
        } else {
            $rules['attachments'] = 'required|array|min:1';
        }

        if ($this->details) {
            foreach ($this->details as $key => $detail) {
                if (isset($detail['is_payment_begin']) && !$detail['is_payment_begin'] && isset($detail['contract_type']) && $detail['contract_type'] == 3 && in_array($this->type, [BillPaymentRequest::CHI_TRA_LAI_KHACH_HANG, BillPaymentRequest::CHI_HOA_HONG_KHACH_HANG])) {
                    $rules['details.'.$key.'.product_export_requests'] = 'required';
                    if (isset($detail['product_export_requests'])) {
                        foreach ($detail['product_export_requests'] as $key1 => $product_export_request) {
                            $rules['details.'.$key.'.product_export_requests.'.$key1.'.allocated_value'] = 'required|numeric|min:0';
                            $rules['details.'.$key.'.product_export_requests.'.$key1.'.product_export_request_id'] = 'required';
                        }
                    }

                }
                if ($type_delivery == true && !$detail['need_payment']) {
                } else {
                    $rules['details.'.$key.'.payment_money_request'] = 'required|numeric|min:1';
                }
            }
        }


        return $rules;
    }

    public function messages()
    {
        return [
            'type_payment.required' => 'Bắt buộc nhập',
            'type_payment.numeric' => 'Phải là số',
            'type.required' => 'Bắt buộc nhập',
            'type.numeric' => 'Phải là số',
            'reason.required' => 'Bắt buộc nhập',
            'note.required' => 'Bắt buộc nhập',
            'note_accountant_dept.required' => 'Bắt buộc nhập',
            'note_chief_accountant.required' => 'Bắt buộc nhập',
            'type_money_id.required' => 'Bắt buộc nhập',
            'exchange_rate.required' => 'Bắt buộc nhập',
            'type_object.required' => 'Bắt buộc nhập',

            'customer_id.required' => 'Bắt buộc nhập',
            'account_number.required' => 'Bắt buộc nhập',
            'account_name.required' => 'Bắt buộc nhập',
            'bank_name.required' => 'Bắt buộc nhập',
            'bank_branch.required' => 'Bắt buộc nhập',
            'bank_province_id.required' => 'Bắt buộc nhập',
            'bank_province_name.required' => 'Bắt buộc nhập',

            'bank_id.required' => 'Bắt buộc nhập',
            'bank_address.required' => 'Bắt buộc nhập',

            'mid_bank_id.required' => 'Bắt buộc nhập',
            'mid_account_name.required' => 'Bắt buộc nhập',
            'mid_account_number.required' => 'Bắt buộc nhập',
            'mid_bank_name.required' => 'Bắt buộc nhập',
            'mid_bank_address.required' => 'Bắt buộc nhập',

            'cost.required' => 'Bắt buộc nhập',

            'details.required' => 'Bắt buộc nhập',
            'details.array' => 'Phải là mảng',
            'details.*.payment_money_request.required' => 'Bắt buộc nhập',
            'details.*.payment_money_request.numeric' => 'Phải là số',
            'details.*.customer_id.required' => 'Bắt buộc nhập',
            'details.*.customer_id.exists' => 'Không tồn tại',
            'details.*.supplier_id.required' => 'Bắt buộc nhập',
            'details.*.employee_id.required' => 'Bắt buộc nhập',
            'details.*.contractable_id.required' => 'Bắt buộc nhập',
            'details.*.type_contract_import.required' => 'Bắt buộc nhập',

        ];
    }
}
