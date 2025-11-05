<?php

use App\Model\Sale\ServiceLevel;
use Illuminate\Database\Seeder;

class UpdateBenefitCoefficientToServiceLevelsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $service_levels = ServiceLevel::all();
        foreach ($service_levels as $item) {
            $item->benefit_coefficient = 1;
            $item->save();
        }
    }
}
