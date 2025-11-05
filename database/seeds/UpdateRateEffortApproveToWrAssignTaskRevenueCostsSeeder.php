<?php

use App\Model\Customers\WrAssignTaskRevenueCost;
use Illuminate\Database\Seeder;

class UpdateRateEffortApproveToWrAssignTaskRevenueCostsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $revenueCosts = WrAssignTaskRevenueCost::whereNull('rate_effort_approve')->get();
        foreach ($revenueCosts as $revenueCost) {
            $revenueCost->rate_effort_approve = $revenueCost->rate_effort;
            $revenueCost->rate_effort_result = $revenueCost->rate_effort_approve * $revenueCost->benefit_rate;
            $revenueCost->save();
        }
    }
}
