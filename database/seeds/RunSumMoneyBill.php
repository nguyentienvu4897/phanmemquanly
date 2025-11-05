<?php

use App\Model\IncomeExpenditure\BillAdjustDeptRequest;
use App\Model\IncomeExpenditure\BillIncomeReport;
use App\Model\IncomeExpenditure\BillPayment;
use Illuminate\Database\Seeder;

class RunSumMoneyBill extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
//        $bill_payments = BillPayment::query()->get();
//        foreach ($bill_payments as $bill_payment) {
//            $bill_payment->sum_payment_money_request_exchange = $bill_payment->details->sum('payment_money_request_exchange');
//            $bill_payment->sum_payment_money_approve_exchange = $bill_payment->details->sum('payment_money_approve_exchange');
//            $bill_payment->save();
//        }
//
//        $bill_adjust_dept_requests = BillAdjustDeptRequest::query()->with(['details.items'])->get();
//        foreach ($bill_adjust_dept_requests as $bill_adjust_dept_request) {
//            $total_amount = 0;
//            foreach ($bill_adjust_dept_request->details as $detail) {
//                foreach ($detail->items as $item) {
//                    $total_amount += $item->money_new;
//                }
//            }
//            $bill_adjust_dept_request->total_amount = $total_amount;
//            $bill_adjust_dept_request->save();
//        }

        $bill_income_reports = BillIncomeReport::query()->with(['details'])->get();
        foreach ($bill_income_reports as $bill_income_report) {
            $bill_income_report->sum_money = $bill_income_report->details->sum('money');
            $bill_income_report->sum_money_exchange = $bill_income_report->details->sum('money_exchange');
            $bill_income_report->save();
        }
    }
}
