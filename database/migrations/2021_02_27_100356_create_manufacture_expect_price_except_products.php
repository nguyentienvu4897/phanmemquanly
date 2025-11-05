<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateManufactureExpectPriceExceptProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('manufacture_expect_price_except_products', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('manufacture_expect_price_id')->nullable();
            $table->foreign('manufacture_expect_price_id', 'mepep_mep')->references('id')->on('manufacture_expect_prices');
            $table->unsignedBigInteger('product_id')->nullable();
            $table->foreign('product_id', 'mepep_p')->references('id')->on('products');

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
        Schema::dropIfExists('manufacture_expect_price_except_products');
    }
}
