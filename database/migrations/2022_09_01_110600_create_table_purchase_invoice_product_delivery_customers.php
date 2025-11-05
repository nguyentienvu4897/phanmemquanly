<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTablePurchaseInvoiceProductDeliveryCustomers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchase_invoice_product_delivery_customers', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('purchase_invoice_id');
            $table->bigInteger('pi_product_id');
            $table->bigInteger('pi_product_delivery_id');
            $table->bigInteger('order_request2_id');
            $table->bigInteger('customer_id');
            $table->string('customer_name');
            $table->string('customer_code');
            $table->integer('order_qty');
            $table->integer('qty');
            $table->tinyInteger('method');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('purchase_invoice_product_delivery_customers');
    }
}
