<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInlandProductArrivedNewProductDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inland_product_arrived_new_product_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('inland_product_arrived_new_product_id');
            $table->bigInteger('inland_product_arrived_new_id');
            $table->bigInteger('inland_buy_contract_new_detail_id');
            $table->bigInteger('inland_order_request_new_id');
            $table->bigInteger('product_id');
            $table->bigInteger('unit_id');
            $table->bigInteger('customer_id')->nullable();
            $table->string('customer_name')->nullable();
            $table->tinyInteger('type');
            $table->float('qty')->default(0);
            $table->float('price', 16, 2)->default(0);
            $table->float('amount', 16, 2)->default(0);
            $table->dateTime('date_needed')->nullable();
            $table->string('request_note')->nullable();
            $table->tinyInteger('status')->default(0);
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
        Schema::dropIfExists('inland_product_arrived_new_product_details');
    }
}
