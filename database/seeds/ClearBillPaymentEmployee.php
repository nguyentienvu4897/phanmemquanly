<?php

use App\Model\Accounting\AccountDetail;
use App\Model\IncomeExpenditure\BillIncome;
use App\Model\IncomeExpenditure\BillIncomeReport;
use App\Model\IncomeExpenditure\BillIncomeReportDetail;
use App\Model\IncomeExpenditure\BillPayment;
use App\Model\IncomeExpenditure\BillPaymentDetail;
use Illuminate\Database\Seeder;

class ClearBillPaymentEmployee extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // $bills = BillPayment::query()->where('type', 4)->get();
        // foreach ($bills as $bill) {
        //     BillPaymentDetail::query()->where('bill_payment_id', $bill->id)->delete();
        //     AccountDetail::query()->where('invoiceable_id', $bill->id)->where('invoiceable_type', BillPayment::class)->delete();
        //     $bill->delete();
        // }

        $bills = BillIncomeReport::query()->where('code', 'TPE.PBC0823.00003')->get();
        foreach ($bills as $bill) {
            BillIncomeReportDetail::query()->where('parent_id', $bill->id)->delete();
            AccountDetail::query()->where('invoiceable_id', $bill->id)->where('invoiceable_type', BillIncomeReport::class)->delete();
            $bill->delete();
        }
    }
}
