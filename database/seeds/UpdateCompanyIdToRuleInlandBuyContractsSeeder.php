<?php

use App\Model\Order\RuleInlandBuyContract;
use Illuminate\Database\Seeder;

class UpdateCompanyIdToRuleInlandBuyContractsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $results = RuleInlandBuyContract::where('company_id', 0)->get();
        foreach ($results as $result) {
            $result->company_id = $result->employee_create->info->company_id;
            $result->department_id = $result->employee_create->info->department_id;
            $result->part_id = $result->employee_create->info->part_id;
            $result->save();
        }
    }
}
