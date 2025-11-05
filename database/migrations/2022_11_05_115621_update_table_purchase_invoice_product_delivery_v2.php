<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTablePurchaseInvoiceProductDeliveryV2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purchase_invoice_product_deliveries', function (Blueprint $table) {
            $table->dropColumn('delivery_expected_time');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('purchase_invoice_product_deliveries', function (Blueprint $table) {
            $table->dateTime('delivery_expected_time');
        });
    }
}
