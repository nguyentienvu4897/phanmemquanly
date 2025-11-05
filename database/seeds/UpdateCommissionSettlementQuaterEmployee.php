<?php

use App\Model\Accounting\BillCommissionSettlementQuarterEmployee;
use Illuminate\Database\Seeder;

class UpdateCommissionSettlementQuaterEmployee extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $bills = BillCommissionSettlementQuarterEmployee::query()->with('employee.info')->get();
        foreach($bills as $bill) {
            $info = $bill->employee->info;
            $bill->employee_company_id = $info->company_id;
            $bill->employee_department_id = $info->department_id;
            $bill->employee_part_id = $info->part_id;
            $bill->save();
        }
    }
}
