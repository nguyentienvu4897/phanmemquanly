<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInlandPurchaseInvoiceProductDeliveryCustomers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inland_purchase_invoice_product_delivery_customers', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('inland_purchase_invoice_id');
            $table->bigInteger('inland_pi_product_id');
            $table->bigInteger('inland_pi_product_delivery_id');
            $table->bigInteger('inland_order_request_new_id')->nullable();
            $table->bigInteger('inland_order_request_new_detail_id')->nullable();
            $table->bigInteger('customer_id')->nullable();
            $table->string('customer_name')->nullable();
            $table->string('customer_code')->nullable();
            $table->integer('order_qty')->default(0);
            $table->integer('qty')->default(0);
            $table->tinyInteger('type_order_company')->default(0);
            $table->float('contracted_qty')->default(0);
            $table->float('completed_qty')->default(0);
            $table->dateTime('delivery_expected_time')->nullable();
            $table->dateTime('expected_time')->nullable();
            $table->string('request_note')->nullable();
            $table->dateTime('date_needed')->nullable();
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
        Schema::dropIfExists('inland_purchase_invoice_product_delivery_customers');
    }
}
