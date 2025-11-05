<?php

use Illuminate\Database\Seeder;

class InitServiceConfigPriceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $config = new \App\Model\Sale\ServicePriceConfig();
        $config->sale_max_percent = 1;
        $config->coefficient_cost_price_service = 1;
        $config->created_by = 13;
        $config->updated_by = 13;

        $config->save();
    }
}
