<?php

use App\Model\Warehouse\PrepickCancelRequest;
use Illuminate\Database\Seeder;

class UpdateDepartmentToPrepickCancelRequestsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $query = PrepickCancelRequest::whereNull('department_id')->get();
        foreach ($query as $item) {
            $item->department_id = $item->employee_create->info->department_id;
            $item->part_id = $item->employee_create->info->part_id;
            $item->save();
        }
    }
}
