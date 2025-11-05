<?php

use Illuminate\Database\Seeder;
use App\Model\Sale\Customer;
use phpseclib3\Crypt\Random;
use App\Model\Sale\CustomerContact;

class RandomCustomerData extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Random customer phone And Tax number
        $customers = Customer::all();
        foreach ($customers as $customer) {
            if(!is_null($customer->tax_code)) {
                $customer->tax_code = substr(str_shuffle($customer->tax_code), 0, 10);
            }
            if(!is_null($customer->mobile)) {
                $customer->mobile = substr(str_shuffle($customer->mobile), 0, 10); 
            }
            $customer->save();
        }
        // Random customer phone And Tax number
        $customercontacts = CustomerContact::all();
        foreach ($customercontacts as $customer_contact) {
            if(!is_null($customer_contact->phones)) {
                $customer_contact->phones = substr(str_shuffle($customer_contact->phones), 0, 10);
                $customer_contact->save();
            }
        }
    }
}
