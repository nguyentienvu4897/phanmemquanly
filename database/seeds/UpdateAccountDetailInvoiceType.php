<?php

use App\Model\Accounting\AccountDetail;
use App\Model\IncomeExpenditure\BillIncome;
use App\Model\IncomeExpenditure\BillIncomeReport;
use App\Model\IncomeExpenditure\BillPayment;
use App\Model\IncomeExpenditure\BillPaymentAuthorization;
use Illuminate\Database\Seeder;

class UpdateAccountDetailInvoiceType extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $account_details = AccountDetail::query()->with([
            'invoiceable'
        ])->get();
        foreach ($account_details as $account_detail) {
            $invoiceable = $account_detail->invoiceable ?? null;
            if ($invoiceable) {
                if ($account_detail->invoiceable_type == BillPayment::class || $account_detail->invoiceable_type == BillPaymentAuthorization::class) {
                    $type = $invoiceable->bill_payment_request->type ?? null;
                } else if ($account_detail->invoiceable_type == BillIncome::class) {
                    $type = $invoiceable->bill_income_request->type ?? null;
                } else if ($account_detail->invoiceable_type == BillIncomeReport::class) {
                    $type = $invoiceable->type ?? null;
                }
                $account_detail->invoice_type = $type ?? null;
            }

        }
    }
}
