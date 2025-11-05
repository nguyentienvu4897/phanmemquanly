<?php

use App\Model\Accounting\AccountDetail;
use Illuminate\Database\Seeder;

class SyncAccountDetail extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $accs = AccountDetail::query()
            ->whereRaw('money_value != money_value_exchange')
            ->where('currency_id', 1)->where('exchange_rate', 1)->get();
        foreach ($accs as $acc) {
            $acc->money_value_exchange = $acc->money_value;
            $acc->save();
        }
    }
}
