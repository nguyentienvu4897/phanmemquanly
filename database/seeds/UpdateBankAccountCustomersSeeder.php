<?php

use App\Model\Sale\Customer;
use App\Model\Sale\CustomerContact;
use App\Model\Sale\CustomerContactHasBankAccount;
use App\Model\Sale\CustomerHasBankAccount;
use Illuminate\Database\Seeder;

class UpdateBankAccountCustomersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $customers = Customer::whereNotNull('account_number')
        ->whereNotNull('account_name')
        ->where('account_number', '!=', '')
        ->where('account_name', '!=', '')
        ->get();
        foreach ($customers as $customer) {
            $customer_accounts = [
                'customer_id' => $customer->id,
                'account_number' => $customer->account_number,
                'account_name' => $customer->account_name,
                'bank_name' => $customer->bank_name,
                'bank_province_id' => $customer->bank_province_id,
                'bank_branch' => $customer->bank_branch,
            ];
            if (!CustomerHasBankAccount::where('customer_id', $customer->id)->exists()) {
                $customer_bank_accounts = new CustomerHasBankAccount();
                $customer_bank_accounts->fill($customer_accounts);
                $customer_bank_accounts->save();
            }
        }

        $customer_contacts = CustomerContact::whereNotNull('account_number')
        ->whereNotNull('account_name')
        ->where('account_number', '!=', '')
        ->where('account_name', '!=', '')
        ->get();
        foreach ($customer_contacts as $customer_contact) {
            $customer_contact_accounts = [
                'customer_id' => $customer_contact->customer_id,
                'customer_contact_id' => $customer_contact->id,
                'account_number' => $customer_contact->account_number,
                'account_name' => $customer_contact->account_name,
                'bank_name' => $customer_contact->bank_name,
                'bank_province_id' => $customer_contact->bank_province_id,
                'bank_branch' => $customer_contact->bank_branch,
            ];
            if (!CustomerContactHasBankAccount::where('customer_contact_id', $customer_contact->id)->exists()) {
                $customer_contact_bank_accounts = new CustomerContactHasBankAccount();
                $customer_contact_bank_accounts->fill($customer_contact_accounts);
                $customer_contact_bank_accounts->save();
            }
        }
    }
}
