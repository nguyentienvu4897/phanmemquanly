<?php

use App\Model\IncomeExpenditure\BillPaymentRequestDetail;
use Illuminate\Database\Seeder;

class UpdateExchangeMoneyToBillPaymentRequestDetailsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $payment_money_request_exchanges = BillPaymentRequestDetail::where('payment_money_request', '!=', 0)->where('payment_money_request_exchange', 0)->get();
        foreach ($payment_money_request_exchanges as $item) {
            $exchange_rate = $item->bill_payment_request->exchange_rate;
            $item->payment_money_request_exchange = $item->payment_money_request * $exchange_rate;
            $item->save();
        }

        $payment_money_approve_exchanges = BillPaymentRequestDetail::where('payment_money_approve', '!=', 0)->where('payment_money_approve_exchange', 0)->get();
        foreach ($payment_money_approve_exchanges as $item) {
            $exchange_rate = $item->bill_payment_request->exchange_rate;
            $item->payment_money_approve_exchange = $item->payment_money_approve * $exchange_rate;
            $item->save();
        }

        $payment_money_manage_exchanges = BillPaymentRequestDetail::where('payment_money_manage', '!=', 0)->where('payment_money_manage_exchange', 0)->get();
        foreach ($payment_money_manage_exchanges as $item) {
            $exchange_rate = $item->bill_payment_request->exchange_rate;
            $item->payment_money_manage_exchange = $item->payment_money_manage * $exchange_rate;
            $item->save();
        }

        $payment_money_accountant_debt_exchanges = BillPaymentRequestDetail::where('payment_money_accountant_debt', '!=', 0)->where('payment_money_accountant_debt_exchange', 0)->get();
        foreach ($payment_money_accountant_debt_exchanges as $item) {
            $exchange_rate = $item->bill_payment_request->exchange_rate;
            $item->payment_money_accountant_debt_exchange = $item->payment_money_accountant_debt * $exchange_rate;
            $item->save();
        }

        $payment_money_chief_accountant_exchanges = BillPaymentRequestDetail::where('payment_money_chief_accountant', '!=', 0)->where('payment_money_chief_accountant_exchange', 0)->get();
        foreach ($payment_money_chief_accountant_exchanges as $item) {
            $exchange_rate = $item->bill_payment_request->exchange_rate;
            $item->payment_money_chief_accountant_exchange = $item->payment_money_chief_accountant * $exchange_rate;
            $item->save();
        }
    }
}
