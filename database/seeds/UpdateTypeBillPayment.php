<?php

use App\Model\IncomeExpenditure\BillPayment;
use App\Model\IncomeExpenditure\BillPaymentAuthorization;
use Illuminate\Database\Seeder;

class UpdateTypeBillPayment extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $bills = BillPayment::query()->with('bill_payment_request')->whereNull('type_payment')->get();
        foreach ($bills as $bill) {
            $bill->type = $bill->bill_payment_request->type;
            $bill->type_payment = $bill->bill_payment_request->type_payment;
            $bill->type_money_id = $bill->bill_payment_request->type_money_id;
            $bill->exchange_rate = $bill->bill_payment_request->exchange_rate;
            $bill->save();
        }
        $bills = BillPaymentAuthorization::query()->with('bill_payment_request')->where('type_payment', 0)->get();
        foreach ($bills as $bill) {
            $bill->type = $bill->bill_payment_request->type;
            $bill->type_payment = $bill->bill_payment_request->type_payment;
            $bill->type_money_id = $bill->bill_payment_request->type_money_id;
            $bill->exchange_rate = $bill->bill_payment_request->exchange_rate;
            $bill->save();
        }
    }
}
