<?php

use App\Model\Sale\Customer;
use Illuminate\Database\Seeder;

class UpdateCustomerRecordSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $customers = Customer::where('is_manufacturer', 1)->get();
        foreach ($customers as $customer) {
            if (!$customer->customer_vehicle_manufacts()->count()) {
                $customer->is_manufacturer = 0;
                $customer->save();
            }
        }
    }
}
