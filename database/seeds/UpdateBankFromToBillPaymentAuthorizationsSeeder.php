<?php

use App\Model\Common\CompanyAccount;
use App\Model\IncomeExpenditure\BillPaymentAuthorization;
use Illuminate\Database\Seeder;

class UpdateBankFromToBillPaymentAuthorizationsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $bill = BillPaymentAuthorization::whereNull('bank_from')->get();
        foreach ($bill as $item) {
            $account_from = CompanyAccount::findOrFail($item->account_from);
            $item->bank_from = $account_from->bank_id;
            $item->save();
        }
    }
}
