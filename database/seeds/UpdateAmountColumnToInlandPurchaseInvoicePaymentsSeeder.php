<?php

use App\Model\Order\InlandPurchaseInvoice;
use App\Model\Order\InlandPurchaseInvoicePayment;
use Illuminate\Database\Seeder;

class UpdateAmountColumnToInlandPurchaseInvoicePaymentsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $payments = InlandPurchaseInvoicePayment::all();
        foreach ($payments as $item) {
            $parent = InlandPurchaseInvoice::findOrFail($item->inland_purchase_invoice_id);
            $total_amount_product = 0;
            $total_cost = 0;
            $total_vat_cost = 0;
            $promotion_vat_cost = 0;
            $vat_cost = 0;
            $result = 0;
            $result1 = 0;
            if ($parent->products) {
                foreach ($parent->products as $product) {
                    if ($product->deliveries) {
                        foreach ($product->deliveries as $delivery) {
                            $result += $delivery->amount_after_discount;
                            $result1 += $delivery->vat_cost;
                        }
                    }
                }
            }
            if ($parent->promotions) {
                $total_amount_product = $parent->promotions->reduce(function($acc, $cur) {
                    return $acc + $cur->amount_after_discount;
                }, $result);

                $promotion_vat_cost = $parent->promotions->reduce(function($acc, $cur) {
                    return $acc + $cur->vat_cost;
                }, 0);
            }

            if ($parent->costs) {
                $total_cost = $parent->costs->reduce(function($acc, $cur) {
                    return $acc + $cur->value;
                }, 0);

                $vat_cost = $parent->costs->reduce(function($acc, $cur) {
                    return $acc + $cur->vat_cost;
                }, 0);
            }

            $total_vat_cost = $result1 + $promotion_vat_cost + $vat_cost;

            $parent->total_pay = $total_amount_product + $total_cost + $total_vat_cost;
            $parent->save();

            $item->amount = $item->percent * $parent->total_pay / 100;
            $item->save();
        }
    }
}
