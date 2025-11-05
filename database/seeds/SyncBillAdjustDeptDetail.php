<?php

use App\Model\Common\CompanyAccount;
use App\Model\IncomeExpenditure\BillAdjustDeptDetail;
use Illuminate\Database\Seeder;

class SyncBillAdjustDeptDetail extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $bills = BillAdjustDeptDetail::query()->get();
        foreach ($bills as $bill) {
            $bill->bank_code = $bill->bank->code ?? null;
            $bill->bank_name = $bill->bank->name ?? null;
            $company_account = CompanyAccount::query()->where('account_number', $bill->account_number)->where('bank_id', $bill->bank_id)->first();
            $bill->account_name = $company_account->account_name ?? null;
            $bill->save();
        }
    }
}
