<?php

namespace App\Http\Requests\IncomeExpenditure\BillAdjustDept;

use App\Employee;
use App\Http\Requests\BaseRequest;
use App\Model\Accounting\Account;
use App\Model\Accounting\AccountDetail;
use App\Model\Order\BuyContract2;
use App\Model\Order\InlandBuyContract;
use App\Model\Order\InlandBuyContract2;
use App\Model\Order\InlandBuyContractNew;
use App\Model\Sale\Customer;
use App\Model\Sale\Supplier;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/**
 * @property $details
 */
class BillAdjustDeptStoreRequest extends BaseRequest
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
            'bill_adjust_dept_request_id' => 'nullable|exists:bill_adjust_dept_requests,id',
            'monthly_commission_accounting_request_id' => 'nullable|exists:monthly_commission_accounting_requests,id',
            'addition_accounting_request_id' => 'nullable|exists:addition_accounting_requests,id',
            'note' => 'required',
            'type_money_id' => 'required',
            'exchange_rate' => 'required',
            'details' => 'required|array',
            'details.*.account_id' => 'required|exists:accounts,id',
            'details.*.money_value_dept' => 'required|numeric|min:0',
            'details.*.money_value_has' => 'required|numeric|min:0',
            'details.*.note' => 'required',
            'details.*.group_record' => 'required',
        ];
        if (isset($this->details)) {
            foreach($this->details as $key => $detail) {
                if (isset($detail['account_id'])) {
                    /** @var Account $account */
                    $account = Account::query()->where('id', $detail['account_id'])->first();
                    // nếu tài khoản là tài khoản công nợ thì bắt buộc khách hàng
                    if ($account->is_account_follow_dept) {
                        $rules['details.'.$key.'.objectable_id'] = 'required';
                    }
                    // nếu tài khoản 1211 1212 1213 thì bắt buộc ngân hàng và tài khoản
                    if (in_array($detail['account_id'], [6,7,8]) ) {
                        $rules['details.'.$key.'.bank_id'] = 'required';
                        $rules['details.'.$key.'.bank_account_number'] = 'required';
                    }
                    $accounts = Account::query()->where('type', 5)->pluck('id')->toArray();
                    if (in_array($detail['account_id'], $accounts) ) {
                        $rules['details.'.$key.'.cost_debt_id'] = 'required';
                    }
                    // Nếu tài khoản 3361
                    $account = Account::query()->where('id', $detail['account_id'])->first();
                    if (isset($detail['account_id']) && ($detail['account_id'] == 119)) {
                        $rules['details.'.$key.'.objectable_id'] = 'required';
                    }
                }
                if (isset($detail['account_id']) && isset($detail['objectable_id']) && $detail['objectable_type'] == Customer::class) {
                    // nếu không là khách không rõ và tài khoản 1311 1312 thì bắt buộc hợp đồng
                    $customer_undefined = Customer::query()->where('fullname', 'KHÁCH KHÔNG RÕ')->first();
                    if (($detail['account_id'] == 22 || $detail['account_id'] == 23 ) && !((isset($customer_undefined) && $customer_undefined->id == $detail['objectable_id']) || $detail['objectable_id'] == 10929)) {
                        $rules['details.'.$key.'.contractable_id'] = 'required';
                    }
                }

                // neu tai khoan 35241 , 3351 thi bat buoc chon don hang/don hang, ma vu viec
                if (isset($detail['account_id']) && in_array($detail['account_id'], [148, 117])) {
                    $rules['details.'.$key.'.contractable_id'] = 'required';
                    $rules['details.'.$key.'.work_id'] = 'required';
                }


                // nếu tài khoản 33481 thì bắt buộc chọn mã vụ việc
                if (isset($detail['account_id']) && in_array($detail['account_id'], [116, 305,261,260])) {
                    $rules['details.'.$key.'.work_id'] = 'required';
                }

                // nếu là hợp đồng nguyên tắc, phụ lục NT và không có phiếu điều chỉnh công nợ và không điều chỉnh số du đầu kì
                if (!$this->bill_adjust_dept_request_id  && isset($detail['contract_type']) && in_array($detail['contract_type'], [3]) && $detail['is_begin'] != 1) {
                    $rules['details.'.$key.'.exportable_id'] = 'required';
                }

                // nếu tài khoản 331 thì bắt buộc chọn hd
                $string_331 = AccountDetail::getAccountChild(331);
                $array_331 = explode(',', $string_331);
                if (isset($detail['account_id']) && in_array($detail['account_id'], $array_331)) {
                    $rules['details.'.$key.'.contractable_id'] = 'required';
                }
            }
        }
        return $rules;
    }

    public function messages()
    {
        return [
            'bill_adjust_dept_request_id.exists' => 'Không tồn tại',
            'note.required' => 'Bắt buộc nhập',
            'type_money_id.required' => 'Bắt buộc nhập',
            'exchange_rate.required' => 'Bắt buộc nhập',
            'details.required' => 'Bắt buộc nhập',
            'details.array' => 'Phải là mảng',

            'details.*.account_id.required' => 'Bắt buộc nhập',
            'details.*.customer_id.required' => 'Bắt buộc nhập',
            'details.*.customer_id.exists' => 'Không tồn tại',
            'details.*.contract_id.required' => 'Bắt buộc nhập'
        ];
    }
}
