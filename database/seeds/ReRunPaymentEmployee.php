<?php

use App\Model\Accounting\Account;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\Work;
use App\Model\IncomeExpenditure\BillPayment;
use App\Model\IncomeExpenditure\BillPaymentDetail;
use Illuminate\Database\Seeder;

class ReRunPaymentEmployee extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $bill_re_runs = BillPaymentDetail::query()->whereHas('bill_payment', function ($sql) {
            $sql->where('status', BillPayment::STATUS_APPROVED);
        })->where(function ($q) {
            $q->orWhere('diff_employee', '<', 0)
            ->orWhere('commission_month', '<', 0)
            ->orWhere('commission_quarter', '<', 0)
            ->orWhere('commission_bonus_quarter', '<', 0)
            ->orWhere('delivery_money', '<', 0);
        })
        ->orderBy('created_at', 'asc')->get();
        $bill_payment_ids = [];
        foreach ($bill_re_runs as $bill_re_run) {
            $parent = $bill_re_run->bill_payment;
            if (!in_array($bill_re_run->bill_payment_id, $bill_payment_ids)) {
                $bill_payment_ids[] = $bill_re_run->bill_payment_id;
            }
            $data_commission = $this->getDataCommissionEmployee($bill_re_run->created_at, $bill_re_run->employee_id, $parent->payment_department_id);
            $bill_re_run->diff_employee = $data_commission->diff_employee;
            $bill_re_run->commission_month = $data_commission->commission_month;
            $bill_re_run->commission_quarter = $data_commission->commission_quarter;
            $bill_re_run->commission_bonus_quarter = $data_commission->commission_bonus_quarter;
            $bill_re_run->delivery_money = $data_commission->delivery_money;

            $bill_re_run->payment_diff_employee = $data_commission->payment_diff_employee;
            $bill_re_run->payment_commission_month = $data_commission->payment_commission_month;
            $bill_re_run->payment_commission_quarter = $data_commission->payment_commission_quarter;
            $bill_re_run->payment_commission_bonus_quarter = $data_commission->payment_commission_bonus_quarter;
            $bill_re_run->payment_delivery_money = $data_commission->payment_delivery_money;

            $sum = $bill_re_run->payment_diff_employee + $bill_re_run->payment_commission_month + $bill_re_run->payment_commission_quarter + $bill_re_run->payment_commission_bonus_quarter + $bill_re_run->payment_delivery_money;
            $bill_re_run->payment_money_request = $sum;
            $bill_re_run->payment_money_request_exchange = $sum;
            $bill_re_run->payment_money_approve = $sum;
            $bill_re_run->payment_money_approve_exchange = $sum;
            $bill_re_run->save();

            // xóa hạch toán cũ đi
            $this->deleteEmployeeAccounting($bill_re_run->employee_id, $parent->id);
            // lưu lại hạch toán mới
            $accounts = [];
            $works = Work::getByCode();

            AccountDetail::createDataSaveDept($accounts, 33481, abs($bill_re_run->payment_diff_employee), $bill_re_run->payment_diff_employee > 0 ? AccountDetail::TYPE_DEPT : AccountDetail::TYPE_HAS , [1111], [Employee::class => $bill_re_run->employee_id, 'employee_department_id' => $this->payment_department_id, Work::class => $works['CLNVKD']]);
            AccountDetail::createDataSaveDept($accounts, 33481, abs($bill_re_run->payment_commission_month), $bill_re_run->payment_commission_month > 0 ? AccountDetail::TYPE_DEPT : AccountDetail::TYPE_HAS, [1111], [Employee::class => $bill_re_run->employee_id, 'employee_department_id' => $this->payment_department_id, Work::class => $works['TNST']]);
            AccountDetail::createDataSaveDept($accounts, 33481, abs($bill_re_run->payment_commission_quarter), $bill_re_run->payment_commission_quarter > 0 ? AccountDetail::TYPE_DEPT : AccountDetail::TYPE_HAS, [1111], [Employee::class => $bill_re_run->employee_id, 'employee_department_id' => $this->payment_department_id, Work::class => $works['TNSQ']]);
            AccountDetail::createDataSaveDept($accounts, 33481, abs($bill_re_run->payment_commission_bonus_quarter), $bill_re_run->payment_commission_bonus_quarter ? AccountDetail::TYPE_DEPT : AccountDetail::TYPE_HAS, [1111], [Employee::class => $bill_re_run->employee_id, 'employee_department_id' => $this->payment_department_id, Work::class => $works['HHTQ']]);
            AccountDetail::createDataSaveDept($accounts, 33481, abs($bill_re_run->payment_delivery_money), $bill_re_run->payment_delivery_money > 0 ? AccountDetail::TYPE_DEPT : AccountDetail::TYPE_HAS, [1111], [Employee::class => $bill_re_run->employee_id, 'employee_department_id' => $this->payment_department_id, Work::class => $works['TVC']]);

            AccountDetail::saveAccountDetail($accounts, $this->id, BillPayment::class, null, null, null, null, $parent->date_accounting);
        }

        // tính lại sum của các phiếu
        foreach ($bill_payment_ids as $bill_payment_id) {
            $this->deleteSumEmployeeAccounting($bill_payment_id);
            $bill_payment = BillPayment::query()->find($bill_payment_id);
            $accounts = [];
            $details = BillPaymentDetail::query()->where('bill_payment_id', $bill_payment_id)->get();
            $sum = 0;
            $sum2 = 0;
            $sum_payment_money_request_exchange = 0;
            $sum_payment_money_approve_exchange = 0;
            foreach ($details as $detail) {
                $sum += $detail->payment_diff_employee > 0 ? $detail->payment_diff_employee : 0;
                $sum += $detail->payment_commission_month > 0 ? $detail->payment_commission_month : 0;
                $sum += $detail->payment_commission_quarter > 0 ? $detail->payment_commission_quarter : 0;
                $sum += $detail->payment_commission_bonus_quarter > 0 ? $detail->payment_commission_bonus_quarter : 0;
                $sum += $detail->payment_delivery_money > 0 ? $detail->payment_delivery_money : 0;

                $sum2 += $detail->payment_diff_employee < 0 ? abs($detail->payment_diff_employee) : 0;
                $sum2 += $detail->payment_commission_month < 0 ? abs($detail->payment_commission_month) : 0;
                $sum2 += $detail->payment_commission_quarter < 0 ? abs($detail->payment_commission_quarter) : 0;
                $sum2 += $detail->payment_commission_bonus_quarter < 0 ? abs($detail->payment_commission_bonus_quarter) : 0;
                $sum2 += $detail->payment_delivery_money < 0 ? abs($detail->payment_delivery_money) : 0;

                $sum_payment_money_request_exchange += $detail->payment_money_request_exchange;
                $sum_payment_money_approve_exchange += $detail->payment_money_approve_exchange;
            }
            $bill_payment->sum_payment_money_request_exchange = $sum_payment_money_request_exchange ;
            $bill_payment->sum_payment_money_approve_exchange = $sum_payment_money_approve_exchange ;
            $bill_payment->save();

            AccountDetail::createDataSaveDept($accounts, 1111, $sum, AccountDetail::TYPE_HAS, [33481]);
            AccountDetail::createDataSaveDept($accounts, 1111, abs($sum2), AccountDetail::TYPE_DEPT, [33481]);
            AccountDetail::saveAccountDetail($accounts, $bill_payment_id, BillPayment::class, null, null, null, null, $bill_payment->date_accounting);
        }
    }

    public function getDataCommissionEmployee($date_to, $employee_id, $department_id) {
        $works = Work::getByCode();
        $query = AccountDetail::query()
            ->select([
                'employee_id',
                DB::raw("(SUM(CASE WHEN work_id = ".$works['CLNVKD']." AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['CLNVKD']." AND type = 1 THEN money_value_exchange ELSE 0 END)) as diff_employee"),

                DB::raw("(SUM(CASE WHEN work_id = ".$works['TNST']." AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['TNST']." AND type = 1 THEN money_value_exchange ELSE 0 END)) as commission_month"),

                DB::raw("(SUM(CASE WHEN work_id = ".$works['TNSQ']." AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['TNSQ']." AND type = 1 THEN money_value_exchange ELSE 0 END)) as commission_quarter"),

                DB::raw("(SUM(CASE WHEN work_id = ".$works['HHTQ']." AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['HHTQ']." AND type = 1 THEN money_value_exchange ELSE 0 END)) as commission_bonus_quarter"),

                DB::raw("(SUM(CASE WHEN work_id = ".$works['TVC']." AND type = 2 THEN money_value_exchange ELSE 0 END)
                - SUM(CASE WHEN work_id = ".$works['TVC']." AND type = 1 THEN money_value_exchange ELSE 0 END)) as delivery_money"),
            ]);
        $query->where('employee_company_id', auth()->user()->info->company_id);

        $query->where('department_id', $department_id);

        $query->where('employee_id', $employee_id);

        $query->whereDate('invoiceable_date_accounting', '<=', $date_to);

        $query->groupBy('employee_id');

        $query->where('account_id', 116);


        return $query->first();
    }

    public function deleteEmployeeAccounting($employee_id, $invoice_id) {
        AccountDetail::query()->where('employee_id', $employee_id)
        ->where('invoiceable_id', $invoice_id)
        ->where('invoiceable_type', BillPayment::class)
        ->where('invoice_type', 4)
        ->delete();
    }

    public function deleteSumEmployeeAccounting($invoice_id) {
        $account_id = Account::query()->where('identify_number', 1111)->value('id');
        AccountDetail::query()->where('invoiceable_id', $invoice_id)
        ->where('invoiceable_type', BillPayment::class)
        ->where('invoice_type', 4)
        ->where('account_id', $account_id)->delete();
    }

}
