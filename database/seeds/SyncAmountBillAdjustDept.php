<?php

use App\Model\IncomeExpenditure\BillAdjustDept;
use Illuminate\Database\Seeder;

class SyncAmountBillAdjustDept extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $bill_adjust_depts = BillAdjustDept::query()->with('details')->get();

        foreach ($bill_adjust_depts as $bill_adjust_dept) {
            $total_amount = 0;
            foreach ($bill_adjust_dept->details as $detail) {
                $total_amount += $detail->money_value_dept_exchange ?? 0;
            }
            $bill_adjust_dept->total_amount = $total_amount;
            $bill_adjust_dept->save();
        }
    }
}
