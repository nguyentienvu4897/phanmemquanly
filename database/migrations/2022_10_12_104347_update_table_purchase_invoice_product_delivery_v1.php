<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTablePurchaseInvoiceProductDeliveryV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purchase_invoice_product_deliveries', function (Blueprint $table) {
            $table->dropColumn('expected_port');
            $table->dropColumn('expected_time');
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
            $table->dateTime('expected_port')->nullable();
            $table->dateTime('expected_time')->nullable();
        });
    }
}
