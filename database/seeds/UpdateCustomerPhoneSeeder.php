<?php

use App\Model\Sale\Customer;
use App\Model\Sale\CustomerContact;
use Illuminate\Database\Seeder;

class UpdateCustomerPhoneSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::beginTransaction();
        try {
            function generate_random_numbers() {
                $random_numbers = "09";
                for ($i = 0; $i < 8; $i++) {
                    $random_numbers .= rand(0, 9);
                }
                return $random_numbers;
            }
            $customers = Customer::query()->get();
            foreach ($customers as $key => $customer) {
                $customer->mobile = generate_random_numbers();
                $customer->save();
            }
            $customer_contacts = CustomerContact::query()->get();
            foreach ($customer_contacts as $key => $customer_contact) {
                $customer_contact->phones = generate_random_numbers();
                $customer_contact->save();
            }
            
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }
}
