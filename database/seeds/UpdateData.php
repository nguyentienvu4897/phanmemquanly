<?php

use App\Model\IncomeExpenditure\BillPaymentRequest;
use Illuminate\Database\Seeder;

class UpdateData extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $bills = BillPaymentRequest::query()->get();
        foreach ($bills as $bill) {
            $bill->customer_name = $bill->customer->fullname ?? null;
            $bill->supplier_name = $bill->supplier->fullname ?? null;
            $bill->employee_name = $bill->employee->fullname ?? null;
            $bill->save();
            foreach ($bill->details as $detail) {
                $detail->customer_name = $detail->customer->fullname ?? null;
                $detail->supplier_name = $detail->supplier->fullname ?? null;
                $detail->employee_name = $detail->employee->fullname ?? null;
                $detail->save();
            }
        }
    }
}
