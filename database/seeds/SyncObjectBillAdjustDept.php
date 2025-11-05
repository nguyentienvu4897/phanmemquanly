<?php

use App\Model\IncomeExpenditure\BillAdjustDeptDetail;
use App\Model\Sale\Customer;
use Illuminate\Database\Seeder;

class SyncObjectBillAdjustDept extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $bills = BillAdjustDeptDetail::query()->whereNotNull('customer_id')->get();
        foreach ($bills as $bill) {
            $bill->objectable_id = $bill->customer_id;
            $bill->objectable_code = $bill->customer_code;
            $bill->objectable_name = $bill->customer_name;
            $bill->objectable_type = Customer::class;
            $bill->save();
        }
    }
}
