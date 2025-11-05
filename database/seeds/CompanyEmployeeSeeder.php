
<?php

use App\Model\Common\EmployeeInfo;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\EmployeeManagePart;
use Illuminate\Database\Seeder;
use App\Product;

class CompanyEmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $employees_info = EmployeeInfo::query()->with('account')->get();
        foreach ($employees_info as $info) {
            $employee = $info->account;
            if ($employee)
                $employee->companies()->sync($info->company_id);
        }

        $rows = EmployeeManageDepartment::query()->with(['employee', 'employee.info'])->get();
        foreach ($rows as $row) {
            if ($row->employee && $row->employee->info) {
                $row->company_id = $row->employee->info->company_id;
                $row->save();
            }
        }

        $rows = EmployeeManagePart::query()->with(['employee', 'employee.info'])->get();
        foreach ($rows as $row) {
            if ($row->employee && $row->employee->info) {
                $row->company_id = $row->employee->info->company_id;
                $row->save();
            }
        }
    }
}
