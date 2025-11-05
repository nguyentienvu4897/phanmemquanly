<?php

use App\Model\Warehouse\CustomDeclarationProduct;
use App\Model\Warehouse\OrderImportRequestProduct;
use Illuminate\Database\Seeder;

class UpdateAmountAfterVatToCustomDelarationProductsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $products = CustomDeclarationProduct::all();
        foreach ($products as $product) {
            $product->amount_after_vat = $product->amount_for_tax + $product->amount_import_tax + $product->amount_environment_tax + $product->amount_anti_dumping_duty;
            $product->save();

            $order_import_request_product = OrderImportRequestProduct::where('custom_declaration_product_id', $product->id)->first();
            if ($order_import_request_product) {
                $order_import_request_product->amount_for_tax = $product->amount_for_tax;
                $order_import_request_product->amount_import_tax = $product->amount_import_tax;
                $order_import_request_product->amount_environment_tax = $product->amount_environment_tax;
                $order_import_request_product->vat_cost = $product->vat_cost;
                $order_import_request_product->amount_after_vat = $product->amount_after_vat;
                $order_import_request_product->save();
            }
        }
    }
}
