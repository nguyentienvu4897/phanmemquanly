<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTablePurchaseInvoiceProductDeliveryV3 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement('alter table purchase_invoice_product_deliveries modify price DOUBLE(16,4) DEFAULT 0');
        DB::statement('alter table purchase_invoice_product_deliveries modify price_after_discount DOUBLE(16,4) DEFAULT 0');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        
    }
}
