<?php

use Illuminate\Database\Seeder;
use App\Model\IncomeExpenditure\BillPaymentRequest;

class UpdateBillPaymentRequestNote extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $bill_payment_requests = BillPaymentRequest::where('type', 3)->with([
            'details',
            'billPayment' => function($q) {
                $q->with('details');
            }])->get();

        foreach ($bill_payment_requests as $item) {
            // update lại lý do chi
            if(!is_null($item->reason)) {
                $item->reason = 'Chi thưởng NVKD';
                $item->save();
            }
            // Update ghi chu theo tung dong chi tiet
            foreach ($item->details as $detail) {
                if(!is_null($detail->note)) {
                    $detail->note = 'Chi thưởng NVKD';
                    $detail->save();
                }
            }
            //  Update phieu chi
            if($item->billPayment()->exists()) {
                $item->billPayment->reason = 'Chi thưởng NVKD';
                $item->billPayment->save();
                // Update chi tiet phieu chi
                foreach ($item->billPayment->details as $dl) {
                    if(!is_null($dl->note)) {
                        $dl->note = 'Chi thưởng NVKD';
                        $dl->save();
                    }
                }
            }

        }
    }
}
