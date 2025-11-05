<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInlandFastDeliveryCustomerProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inland_fast_delivery_customer_products', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('inland_purchase_invoice_id');
            $table->bigInteger('inland_fast_delivery_id');
            $table->bigInteger('inland_fast_delivery_customer_id');
            $table->bigInteger('product_id');
            $table->string('product_name')->nullable();
            $table->string('product_code')->nullable();
            $table->bigInteger('method');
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
        Schema::dropIfExists('inland_fast_delivery_customer_products');
    }
}
