<?php

use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\AccountDetailRef;
use App\Model\IncomeExpenditure\BillPayment;
use App\Model\IncomeExpenditure\BillPaymentDetail;
use Illuminate\Database\Seeder;

class RunBillPayment extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $arr = [89, 34];
        $bills = BillPayment::query()->whereIn('id', $arr)->get();
        foreach ($bills as $bill) {
            BillPaymentDetail::query()->where('bill_payment_id', $bill->id)->update(['account_dept' => 148]);
        }
        $account_details = AccountDetail::query()->whereIn('invoiceable_id', $arr)->where('invoiceable_type', BillPayment::class)
            ->groupBy('invoiceable_id')
            ->get();
        foreach ($account_details as $account_detail) {
            $created_at = $account_detail->created_at;
            /** @var BillPayment $bill */
            $bill = $account_detail->invoiceable;

            $accs = AccountDetail::query()->where('invoiceable_id', $account_detail->invoiceable_id)->where('invoiceable_type', BillPayment::class)->pluck('id')->toArray();
            AccountDetailRef::query()->whereIn('account_detail_id', $accs)->delete();
            AccountDetail::query()->whereIn('id', $accs)->delete();

            $bill->saveAccountsDetail($created_at);
        }

    }
}
