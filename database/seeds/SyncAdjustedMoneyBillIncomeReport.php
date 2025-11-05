<?php

use App\Model\IncomeExpenditure\BillAdjustDept;
use App\Model\IncomeExpenditure\BillAdjustDeptDetail;
use App\Model\IncomeExpenditure\BillIncomeReportDetail;
use Illuminate\Database\Seeder;

class SyncAdjustedMoneyBillIncomeReport extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $bill_income_report_details = BillIncomeReportDetail::query()->get();
        foreach($bill_income_report_details as $bill_income_report_detail) {
            $bill_adjust_dept_details = BillAdjustDeptDetail::query()
                ->select('money_value_dept', 'money_value_dept_exchange')
                ->where('bill_income_report_detail_id', $bill_income_report_detail->id)
                ->whereHas('bill_adjust_dept', function ($sql) {
                    $sql->where('status', BillAdjustDept::STATUS_APPROVED);
                })
                ->whereNotNull('money_value_dept')
                ->get();
            $total_money = 0;
            $total_money_exchange = 0;
            foreach($bill_adjust_dept_details as $bill_adjust_dept_detail) {
                $total_money += $bill_adjust_dept_detail->money_value_dept;
                $total_money_exchange += $bill_adjust_dept_detail->money_value_dept_exchange;
            }
            $bill_income_report_detail->money_adjusted = $total_money;
            $bill_income_report_detail->money_adjusted_exchange = $total_money_exchange;
            $bill_income_report_detail->save();
        }
    }
}
