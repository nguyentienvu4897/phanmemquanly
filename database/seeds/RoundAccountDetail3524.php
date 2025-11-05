<?php

use Illuminate\Database\Seeder;
use App\Model\Accounting\AccountDetail;

class RoundAccountDetail3524 extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $details = AccountDetail::query();
        $details->whereRaw('ROUND(money_value_exchange, 0) <> money_value_exchange')
                // ->where('identify_number', '35241')
                // ->where('work_id', 4)
                ->get();
                // dd($details);
        foreach($details as $detail) {
            dd($detail->money_value_exchange);
        }
    }
}
