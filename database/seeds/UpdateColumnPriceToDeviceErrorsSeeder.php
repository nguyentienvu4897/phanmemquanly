<?php

use App\Model\Common\Company;
use App\Model\Sale\DeviceError;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class UpdateColumnPriceToDeviceErrorsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $deviceErrors = DeviceError::query()->get();
        foreach ($deviceErrors as $key => $deviceError) {
            $company = Company::where('id', $deviceError->employee_create->info->company_id)->first(['work_price', 'coefficient_price_service']);
            if ($deviceError->price == 0) {
                $deviceError->price = $deviceError->recipe_work_norm * $company->work_price * $company->coefficient_price_service;
            }
            $deviceError->save();
        }
    }
}
