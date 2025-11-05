<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInlandBuyContractNewFastDeliveryCustomerProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inland_buy_contract_new_fast_delivery_customer_products', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('inland_buy_contract_new_fast_delivery_customer_id');
            $table->bigInteger('inland_buy_contract_new_fast_delivery_id');
            $table->bigInteger('inland_buy_contract_new_id');
            $table->bigInteger('product_id');
            $table->string('product_name');
            $table->string('product_code');
            $table->string('method');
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
        Schema::dropIfExists('inland_buy_contract_new_fast_delivery_customer_products');
    }
}
