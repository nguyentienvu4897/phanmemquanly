<?php

use App\Model\Customers\WrServiceContractProduct;
use App\Model\Sale\DeviceError;
use Illuminate\Database\Seeder;

class UpdateDisCountRateToWrServiceContractProductsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $products = WrServiceContractProduct::all();
        foreach ($products as $product) {
            $device_error = DeviceError::where('id', $product->device_error_id)->first();
            if ($device_error) {
                $product->discount_rate = $device_error->discount_rate;
                $product->save();
            }
            foreach ($product->product_device_errors as $deviceError) {
                $deviceError->discount_rate = $deviceError->device_error->discount_rate;
                $deviceError->save();
            }
        }
    }
}
