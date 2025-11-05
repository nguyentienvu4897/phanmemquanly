<?php

use App\Model\Order\InlandPurchaseInvoice;
use App\Model\Order\InlandPurchaseInvoiceProductDelivery;
use Illuminate\Database\Seeder;

class UpdateInlandPIPriceSuggest extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data = InlandPurchaseInvoiceProductDelivery::query()->get();
        foreach ($data as $item) {
            $item->price_suggest = $item->price;
            $item->amount_suggest = $item->amount;
            $item->price_after_discount_suggest = $item->price_after_discount;
            $item->amount_after_discount_suggest = $item->amount_after_discount;
            $item->vat_cost_suggest = $item->vat_cost;
            $item->amount_after_vat_suggest = $item->amount_after_vat;
            $item->save();
        }

        $pis = InlandPurchaseInvoice::query()->get();
        foreach ($pis as $pi) {
            $pi->send_approve_time = $pi->created_at;
            $pi->save();
        }
    }
}
