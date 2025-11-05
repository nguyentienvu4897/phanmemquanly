<?php

use App\Model\Customers\WrServiceQuotation;
use Illuminate\Database\Seeder;

class UpdateTotalAfterVatToWrServiceQuotationsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $wrServiceQuotations = WrServiceQuotation::where('type', WrServiceQuotation::QUOTATION)->get();
        foreach ($wrServiceQuotations as $wrServiceQuotation) {
            $total_after_vat = 0;

            if (isset($wrServiceQuotation->product_warrantys) && $wrServiceQuotation->product_warrantys->count() > 0) {
                foreach ($wrServiceQuotation->product_warrantys as $product_warranty) {
                    $total_after_vat += $product_warranty->total_cost;
                    foreach ($product_warranty->choose_services as $product_service) {
                        $total_after_vat += $product_service->total_cost;
                    }
                    foreach ($product_warranty->choose_product_items as $product_item) {
                        $total_after_vat += $product_item->total_cost;
                    }
                }
            }

            if (isset($wrServiceQuotation->product_repairs) && $wrServiceQuotation->product_repairs->count() > 0) {
                foreach ($wrServiceQuotation->product_repairs as $product_repair) {
                    $total_after_vat += $product_repair->total_cost;
                    foreach ($product_repair->choose_services as $product_service) {
                        $total_after_vat += $product_service->total_cost;
                    }
                    foreach ($product_repair->choose_product_items as $product_item) {
                        $total_after_vat += $product_item->total_cost;
                    }
                }
            }

            if (isset($wrServiceQuotation->extend_products) && $wrServiceQuotation->extend_products->count() > 0) {
                foreach ($wrServiceQuotation->extend_products as $extend_product) {
                    foreach ($extend_product->services as $extend_product_service) {
                        $total_after_vat += $extend_product_service->total_price;
                        foreach ($extend_product_service->products as $extend_product_item) {
                            $total_after_vat += $extend_product_item->total_price;
                        }
                    }
                }
            }

            if (isset($wrServiceQuotation->costs) && $wrServiceQuotation->costs->count() > 0) {
                foreach ($wrServiceQuotation->costs as $cost) {
                    $total_after_vat += $cost->total_price;
                }
            }

            if ($wrServiceQuotation->total_after_vat != $total_after_vat) {
                $wrServiceQuotation->total_after_vat = $total_after_vat;
                $wrServiceQuotation->save();
            }
        }
    }
}
