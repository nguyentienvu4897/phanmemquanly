<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTablePurchaseInvoiceProductDeliveryCustomerV6 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purchase_invoice_product_delivery_customers', function (Blueprint $table) {
            $table->text('request_note')->nullable();
            $table->dateTime('date_needed')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('purchase_invoice_product_delivery_customers', function (Blueprint $table) {
            $table->dropColumn('request_note');
            $table->dropColumn('date_needed');
        });
    }
}
