<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInlandOrderRequestProductBuyers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inland_order_request_product_buyers', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('request_product_id');
            $table->foreign('request_product_id')->references('id')->on('inland_order_request_products');
            $table->unsignedBigInteger('buyer_id');
            $table->foreign('buyer_id')->references('id')->on('employees');
            $table->unsignedBigInteger('buyer_group_id');
            $table->foreign('buyer_group_id')->references('id')->on('inland_order_request_product_buyer_groups');
            $table->integer('qty');
            $table->integer('qty_in_contract')->default(0);
            $table->integer('arrived_qty')->default(0);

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
        Schema::dropIfExists('inland_order_request_product_buyers');
    }
}
