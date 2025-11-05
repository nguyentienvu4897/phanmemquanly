<?php

use App\Model\Sale\SettlementContract;
use Illuminate\Database\Seeder;

class UpdateSettlementContract extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $settlements = SettlementContract::query()->whereNull('date_accounting')->get();
        foreach($settlements as $settlement) {
            $settlement->date_accounting = $settlement->approved_time;
            $settlement->save();
        }
    }
}
