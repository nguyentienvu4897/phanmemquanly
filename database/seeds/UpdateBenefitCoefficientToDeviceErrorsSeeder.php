<?php

use App\Model\Sale\DeviceError;
use Illuminate\Database\Seeder;

class UpdateBenefitCoefficientToDeviceErrorsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $device_errors = DeviceError::whereNull('benefit_coefficient')->get();
        foreach ($device_errors as $device_error) {
            $device_error->update(['benefit_coefficient' => 1]);
        }
    }
}
