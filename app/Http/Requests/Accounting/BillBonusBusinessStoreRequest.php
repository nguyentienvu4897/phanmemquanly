<?php

namespace App\Http\Requests\Accounting;

use App\Http\Requests\BaseRequest;
use App\Model\Accounting\BillCommissionSettlementQuarter;
use Illuminate\Validation\Rule;

/**
 * @property $details
 */
class BillBonusBusinessStoreRequest extends BaseRequest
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
            'date_to' => 'required|date_format:Y-m-d|before_or_equal:today',
            'accounting_date' => 'required|date_format:Y-m-d',
            'month_work_id' => [
                function ($attribute, $value, $fail) {
                    $monthPercent = $this->input('month_percent'); // Đảm bảo lấy đúng giá trị từ input
                    if ($monthPercent > 0 && empty($value)) {
                        $fail('Trường Vụ việc thưởng tháng là bắt buộc khi % Thưởng tháng khác 0.');
                    }
                },
            ],
            'quarterly_work_id' => [
                function ($attribute, $value, $fail) {
                    $monthPercent = $this->input('quarterly_percent'); // Đảm bảo lấy đúng giá trị từ input
                    if ($monthPercent > 0 && empty($value)) {
                        $fail('Trường Vụ việc thưởng quý là bắt buộc khi % Thưởng quý khác 0.');
                    }
                },
            ],
            'bill_contracts' => 'required',
            'note' => 'nullable|max:500',
            'status' => 'required',
            'debt_account' => 'required',
            'has_account' => [
                'required',
                Rule::notIn([$this->input('debt_account')]),
            ],
        ];
        if ($this->type == 1) {
            $rules['employee_id'] = ['required'];
        } else {
            $rules['department_settlement_id'] = ['required'];
            $rules['accounting_obj_id'] = ['required'];
        }
        return $rules;
    }

    public function messages()
    {
        return [
            'date_from.date_format' => 'Không đúng định dạng d/m/Y',
            'date_to.date_format' => 'Không đúng định dạng d/m/Y',
            'month_work_id.required_if' => 'Vụ việc thưởng tháng là bắt buộc khi % Thưởng tháng khác 0.',
            'quarterly_work_id.required_if' => 'Vụ việc thưởng quý là bắt buộc khi % Thưởng quý khác 0.',
            'has_account.not_in' => 'Tài khoản có không được trùng với tài khoản nợ.',
        ];
    }
}
