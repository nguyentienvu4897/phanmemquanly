<?php

namespace App\Http\Requests\IncomeExpenditure\BillIncomeReports;

use App\Http\Requests\BaseRequest;
use App\Model\IncomeExpenditure\BillIncomeReport;
use App\Model\Sale\Customer;
use Illuminate\Validation\Rule;

/**
 * @property $details
 */
class BillIncomeReportStoreRequest extends BaseRequest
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
            'type' => 'required|numeric',
            'type_money_id' => 'required',
            'account_dept' => 'required|exists:accounts,id',
            'exchange_rate' => 'required',
            'date_accounting' => 'required|date_format:d/m/Y',
            'bank_id' => 'required',
            'account_number' => 'required',
            'details' => 'required|array',
            'details.*.money' => 'required|numeric|min:0',
            'details.*.note' => 'required',
            'details.*.account_has' => 'required|exists:accounts,id',
            'details.*.customer_id' => Rule::requiredIf($this->type == 1),
        ];
        if (isset ($this->details)) {
            foreach($this->details as $key => $detail) {
                $customer_undefined = Customer::query()->where('fullname', 'KHÁCH KHÔNG RÕ')->first();
                if (isset($detail['account_has']) && isset($detail['customer_id']) && $this->type == 1) {
                    if ( ($detail['account_has'] == 22 || $detail['account_has'] == 23 || $detail['account_has'] == 99 ) && !((isset($customer_undefined) && $customer_undefined->id == $detail['customer_id']) || $detail['customer_id'] == 10929)) {
                        $rules['details.'.$key.'.object_id'] = 'required';
                    }
                }
                if (isset($detail['is_rule_contract']) && $detail['is_rule_contract'] == 'true' && isset($detail['is_begin']) && $detail['is_begin'] != 1) {
                    $rules['details.'.$key.'.export_requestable_id'] = 'required';
                }
            }
        }
        return $rules;
    }

    public function messages()
    {
        return [
            'customer_id.required' => 'Bắt buộc chọn',
            'customer_id.exists' => 'Không tồn tại',
            'type.required' => 'Bắt buộc nhập',
            'type.numeric' => 'Phải là số',
            'payer.required' => 'Bắt buộc nhập',
            'reason.required' => 'Bắt buộc nhập',
            'type_money_id.required' => 'Bắt buộc nhập',
            'exchange_rate.required' => 'Bắt buộc nhập',
            'bank_id.required' => 'Bắt buộc nhập',
            'account_number.required' => 'Bắt buộc nhập',
            'account_dept.required' => 'Bắt buộc chọn',
            'account_dept.exists' => 'Không tồn tại',
            'date_accounting.required' => 'Bắt buộc nhập',
            'date_accounting.date_format' => 'Không đúng định dạng',
            'details.required' => 'Bắt buộc nhập',
            'details.array' => 'Phải là mảng',
            'details.*.note.required' => 'Bắt buộc nhập',
            'details.*.money.required' => 'Bắt buộc nhập',
            'details.*.money.numeric' => 'Phải là số',
            'details.*.account_has.required' => 'Bắt buộc nhập',
            'details.*.account_has.exists' => 'Không tồn tại'
        ];
    }
}
