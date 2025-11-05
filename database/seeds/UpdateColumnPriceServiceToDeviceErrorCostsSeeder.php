<?php

use App\Model\Common\Company;
use App\Model\Sale\DeviceErrorCost;
use Illuminate\Database\Seeder;

class UpdateColumnPriceServiceToDeviceErrorCostsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $deviceErrorCosts = DeviceErrorCost::with('deviceError')->get();
        foreach ($deviceErrorCosts as $key => $deviceErrorCost) {
            if ($deviceErrorCost->deviceError) {
                $priceService = Company::where('id', $deviceErrorCost->deviceError->employee_create->info->company_id)->first('coefficient_price_service_outsource');
                if ($deviceErrorCost->price_service == 0) {
                    $deviceErrorCost->price_service = $deviceErrorCost->price * $priceService->coefficient_price_service_outsource;
                }
                $deviceErrorCost->save();
            }
        }
    }
}
