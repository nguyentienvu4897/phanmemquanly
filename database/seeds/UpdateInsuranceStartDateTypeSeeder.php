<?php

use Illuminate\Database\Seeder;

class UpdateInsuranceStartDateTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $employeeInfos = \App\Model\Common\EmployeeInfo::query()->get();

        foreach ($employeeInfos as $employeeInfo) {

            if($employeeInfo->vacation_start_date) {
                $employeeInfo->vacation_start_date_type = 1;
            }
            if($employeeInfo->insurance_start_date) {
                $employeeInfo->insurance_start_date_type = 1;
            }

            $employeeInfo->save();
        }
    }
}
