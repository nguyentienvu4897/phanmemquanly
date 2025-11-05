<?php

namespace App\Http\Requests\IncomeExpenditure\BillAdjustDeptRequests;

use App\Http\Requests\BaseRequest;
use App\Model\IncomeExpenditure\BillAdjustDeptRequest;
use App\Model\Sale\Customer;
use Illuminate\Validation\Rule;

/**
 * @property $details
 */
class BillAdjustDeptRequestStoreRequest extends BaseRequest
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
     * khach khong ro 10929
     * @return array
     */
    public function rules()
    {
        $rules = [
            'bill_income_report_id' => 'nullable|exists:bill_income_reports,id',
            'note' => 'required',
            'note_reject' => [Rule::requiredIf($this->status == 6)],
            'details' => 'required|array',

            'details.*.customer_old_id' => 'required|exists:customers,id',
            'details.*.money_old' => 'required|numeric|min:0',

            'details.*.items' => 'required|array',
            'details.*.items.*.customer_new_id' => 'required|exists:customers,id',
            'details.*.items.*.contract_new_id' => 'required',
            'details.*.items.*.money_new' => 'required|numeric|min:0',
        ];

        if (isset($this->details)) {
            foreach($this->details as $key => $detail) {
                if ($detail['is_begin'] != 1 && isset($detail['contract_old_type']) && in_array($detail['contract_old_type'], [3,7]) ) {
                    $rules['details.'.$key.'.exportable_id'] = 'required';
                }
                // nếu là khách không rõ thì không bắt buộc hợp đồng

                $customer_undefined = Customer::query()->where('fullname', 'KHÁCH KHÔNG RÕ')->first();
                if ((isset($customer_undefined) && isset($detail['customer_old_id']) && $customer_undefined->id == $detail['customer_old_id']) || $detail['customer_old_id'] == 10929) {
                } else {
                    $rules['details.'.$key.'.contractable_id'] = 'required';
                }
                if (isset($detail['items'])) {
                    foreach($detail['items'] as $key1 => $item) {
                        if (isset($item['contract_new_type']) && in_array($item['contract_new_type'], [3,7]) && $item['is_begin'] != 1) {
                            $rules['details.'.$key.'.items.'.$key1.'.exportable_id'] = 'required';
                        }
                    }
                }
            }
        }
        return $rules;
    }

    public function messages()
    {
        return [
            'bill_income_report_id.exists' => 'Không tồn tại',
            'note.required' => 'Bắt buộc nhập',
            'note_reject.required' => 'Bắt buộc nhập',
            'details.required' => 'Bắt buộc nhập',
            'details.array' => 'Phải là mảng',

            'details.*.customer_old_id.required' => 'Bắt buộc nhập',
            'details.*.customer_old_id.exists' => 'Không tồn tại',
            'details.*.money_old.required' => 'Bắt buộc nhập',

            'details.*.items.*.customer_new_id.required' => 'Bắt buộc nhập',
            'details.*.items.*.customer_new_id.exists' => 'Không tồn tại',
            'details.*.items.*.contract_new_id.required' => 'Bắt buộc nhập',
            'details.*.items.*.money_new.required' => 'Bắt buộc nhập',
        ];
    }
}
