<?php

use App\Model\Accounting\AccountDetail;
use App\Model\Sale\SupportAccountingEmployee;
use Illuminate\Database\Seeder;

class UpdateDepartmentEmployeeAd extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $ads = AccountDetail::query()->whereIn('employee_id', [60])->get();
        foreach ($ads as $ad) {
            $sup_employee  = SupportAccountingEmployee::query()->with(['support_accounting_department'])
                ->where([
                'employee_id' => $ad->employee_id,
                'contractable_id' => $ad->contractable_id
            ])->first();
            if ($sup_employee) {
                $department = $sup_employee->support_accounting_department;
                $ad->employee_department_id = $department->department_id;
                $ad->save();
            }
        }
    }
}
