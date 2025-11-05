<?php

use App\Model\Accounting\BillCommissionSettlementQuarter;
use Illuminate\Database\Seeder;

class UpdateBillCommissionSettlementQuarter extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $bills = BillCommissionSettlementQuarter::query()->get();
        foreach ($bills as $bill) {
            $employess = $bill->employees;
            $sum_income_quarter = 0;
            foreach ($employess as $employee) {
                $employee->sum_income_quarter = $employee->sum_diff_employee_amount + $employee->sum_commission_employee + $employee->sum_commission_bonus_employee;
                $sum_income_quarter += $employee->sum_income_quarter;
                $employee->save();
            }
            $bill->sum_income_quarter = $sum_income_quarter;
            $bill->save();
        }
    }
}
