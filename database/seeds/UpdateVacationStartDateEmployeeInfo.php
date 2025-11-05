<?php

use Carbon\Carbon;
use Illuminate\Database\Seeder;

class UpdateVacationStartDateEmployeeInfo extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $employeeInfos = \App\Model\Common\EmployeeInfo::query()->get();
        foreach ($employeeInfos as $e) {
            $e->vacation_start_date_type = 2;
            $e->vacation_start_date = $e->enter_date;
            $e->save();
        }
    }
}
