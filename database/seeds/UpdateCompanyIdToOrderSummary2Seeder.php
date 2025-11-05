<?php

use App\Model\Order\OrderSummary2;
use Illuminate\Database\Seeder;

class UpdateCompanyIdToOrderSummary2Seeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $results = OrderSummary2::all();
        foreach ($results as $result) {
            $result->company_id = $result->employee_create->info->company_id;
            $result->department_id = $result->employee_create->info->department_id;
            $result->part_id = $result->employee_create->info->part_id;
            $result->save();
        }
    }
}
