<?php

use App\Model\Sale\Customer;
use Illuminate\Database\Seeder;

class UpdateTaxCodeToCustomers extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $customers = Customer::where('tax_code', '')->get();
        foreach ($customers as $customer) {
            $customer->tax_code = null;
            $customer->save();
        }
    }
}
