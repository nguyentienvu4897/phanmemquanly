<?php

use App\Model\Accounting\AccountDetail;
use Illuminate\Database\Seeder;

class SyncSupplierCustomerAccountDetail extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $account_details = AccountDetail::query()->whereNotNull('supplier_id')->get();
        foreach ($account_details as $account_detail) {
            $account_detail->customer_id = $account_detail->supplier_id;
            $account_detail->save();
        }
    }
}
