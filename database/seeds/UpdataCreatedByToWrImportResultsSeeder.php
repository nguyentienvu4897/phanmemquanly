<?php

use App\Employee;
use App\Model\Customers\WrImportResult;
use Illuminate\Database\Seeder;

class UpdataCreatedByToWrImportResultsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // $wrImportResults = WrImportResult::whereDate('created_at', '>=', '2024-12-02')
        //     ->whereDate('created_at', '<=', '2024-12-11')
        //     ->get();
        // foreach ($wrImportResults as $wrImportResult) {
        //     $employee_info_id = $wrImportResult->created_by;
        //     $employee = Employee::where('employee_info_id', $employee_info_id)->first();
        //     if ($employee) {
        //         $wrImportResult->created_by = $employee->id;
        //         $wrImportResult->save();
        //     }
        // }
    }
}
