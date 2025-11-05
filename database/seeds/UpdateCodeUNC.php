<?php

use App\Model\IncomeExpenditure\BillPaymentAuthorization;
use Illuminate\Database\Seeder;

class UpdateCodeUNC extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $bills = BillPaymentAuthorization::query()->get();
        foreach ($bills as $bill) {
            $bill->code = str_replace('.PC', '.UNC', $bill->code);
            $bill->save();
        }
    }
}
