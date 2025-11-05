<?php

use App\Contract;
use Illuminate\Database\Seeder;

class UpdateCustomerInfoToBorrowSellRequests extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $borrow_sell_requests = \App\Model\Warehouse\BorrowSellRequest::query()->get();
        foreach ($borrow_sell_requests as $borrow_sell_request) {

            if ($contract = $borrow_sell_request->contractable) {
                $borrow_sell_request->customer_id = $contract->customer_id;
                $borrow_sell_request->customer_type = $contract->customer_type;
                $borrow_sell_request->customer_name = $contract->customer_name;
                $borrow_sell_request->customer_address = $contract->customer_address;
                $borrow_sell_request->customer_mobile = $contract->customer_mobile;
                $borrow_sell_request->customer_contact_name = $contract->customer_contact_name;
                $borrow_sell_request->customer_contact_phone = $contract->customer_contact_phone;
                $borrow_sell_request->contact_address = $contract->contact_address;
                $borrow_sell_request->delivery_place = get_class($contract) == Contract::class ? $contract->delivery_place : $contract->quotations[0]->delivery_place;

                $borrow_sell_request->save();
            }

        }
    }
}
