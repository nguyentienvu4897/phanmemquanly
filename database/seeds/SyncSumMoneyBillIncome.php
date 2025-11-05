<?php

use App\Model\IncomeExpenditure\BillIncome;
use Illuminate\Database\Seeder;

class SyncSumMoneyBillIncome extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $bills = BillIncome::query()->with(['details'])->get();
        foreach ($bills as $bill) {
            $total = 0;
            if (in_array($bill->status, [BillIncome::STATUS_CREATING, BillIncome::STATUS_AWAITING_APPROVE])) {
                $total = $bill->details->sum('income_money_approve_exchange');
            }
            if ($bill->status == BillIncome::STATUS_APPROVED) {
                $total = $bill->details->sum('income_money_real_exchange');
            }
            $bill->sum_money = $total;
            $bill->save();
        }
    }
}
