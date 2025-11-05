<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTablePurchaseInvoiceProductDeliveryCustomerV4 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purchase_invoice_product_delivery_customers', function (Blueprint $table) {
            $table->float('contracted_qty')->default(0);
            $table->float('completed_qty')->default(0);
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
            $table->dropColumn('contracted_qty');
            $table->dropColumn('completed_qty');
        });
    }
}
