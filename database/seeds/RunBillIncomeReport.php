<?php

use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\AccountDetailRef;
use App\Model\IncomeExpenditure\BillIncomeReport;
use Illuminate\Database\Seeder;

class RunBillIncomeReport extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $account_details = AccountDetail::query()->where('invoiceable_type', BillIncomeReport::class)
            ->where('invoiceable_id', 12)->get();
        $created_at = $account_details[0]->created_at;
        foreach ($account_details as $account_detail) {
            AccountDetailRef::query()->where('account_detail_id', $account_detail->id)->delete();
            $account_detail->delete();
        }
        /** @var BillIncomeReport $bill */
        $bill = BillIncomeReport::query()->where('id', 12)->first();
        $bill->saveAccountsDetail($created_at);
    }
}
