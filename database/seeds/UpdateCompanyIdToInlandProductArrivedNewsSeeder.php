<?php

use App\Model\Order\InlandProductArrivedNew;
use Illuminate\Database\Seeder;

class UpdateCompanyIdToInlandProductArrivedNewsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $results = InlandProductArrivedNew::all();
        foreach ($results as $result) {
            $result->company_id = $result->employee_create->info->company_id;
            $result->department_id = $result->employee_create->info->department_id;
            $result->part_id = $result->employee_create->info->part_id;
            $result->save();
        }
    }
}
