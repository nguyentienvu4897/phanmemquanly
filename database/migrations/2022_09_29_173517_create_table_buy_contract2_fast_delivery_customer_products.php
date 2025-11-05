<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableBuyContract2FastDeliveryCustomerProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('buy_contract2_fast_delivery_customer_products', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('buy_contract2_fast_delivery_customer_id');
            $table->bigInteger('buy_contract2_fast_delivery_id');
            $table->bigInteger('buy_contract2_id');
            $table->bigInteger('product_id');
            $table->string('product_name');
            $table->string('product_code');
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
        Schema::dropIfExists('buy_contract2_fast_delivery_customer_products');
    }
}
