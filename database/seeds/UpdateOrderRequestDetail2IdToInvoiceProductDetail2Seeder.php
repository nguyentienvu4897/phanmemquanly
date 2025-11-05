<?php

use App\Model\Order\BuyContractProductDetail2;
use App\Model\Order\InvoiceProductDetail2;
use Illuminate\Database\Seeder;

class UpdateOrderRequestDetail2IdToInvoiceProductDetail2Seeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $buy_contract_detail2s = BuyContractProductDetail2::all();
        foreach ($buy_contract_detail2s as $buy_contract_detail2) {
            $invoice_product_detail2 = InvoiceProductDetail2::where('buy_contract_detail2_id', $buy_contract_detail2->id)->first();
            if (!$invoice_product_detail2) continue;
            if ($invoice_product_detail2->order_request_detail2_id != $buy_contract_detail2->order_request_detail2_id) {
                $invoice_product_detail2->order_request_detail2_id = $buy_contract_detail2->order_request_detail2_id;
                $invoice_product_detail2->save();
            }
        }
    }
}
