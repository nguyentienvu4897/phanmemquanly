<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductArrivedNotifyProductDetailTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_arrived_notify_product_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('product_arrived_notify_product_id');
            $table->bigInteger('product_arrived_notify_id');
            $table->bigInteger('inland_buy_contract_detail_id');
            $table->bigInteger('inland_order_request_id')->nullable();
            $table->float('qty')->default(0);
            $table->float('qty_arrvied')->default(0);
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
        Schema::dropIfExists('product_arrived_notify_product_details');
    }
}
