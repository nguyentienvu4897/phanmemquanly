<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInlandProductArrivedNewProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inland_product_arrived_new_products', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('inland_product_arrived_new_id');
            $table->bigInteger('inland_buy_contract_new_product_id');
            $table->string('pi_number')->nullable();
            $table->string('pi_date')->nullable();
            $table->bigInteger('product_id');
            $table->string('product_code')->nullable();
            $table->string('product_name')->nullable();
            $table->bigInteger('model_id');
            $table->string('model_name')->nullable();
            $table->bigInteger('unit_id');
            $table->string('unit_name')->nullable();
            $table->bigInteger('brand_id');
            $table->string('brand_name')->nullable();
            $table->bigInteger('origin_id');
            $table->string('origin_name')->nullable();
            $table->bigInteger('manufacture_id');
            $table->string('manufacture_name')->nullable();
            $table->string('all_barcodes')->nullable();
            $table->float('qty')->default(0);
            $table->text('note')->nullable();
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
        Schema::dropIfExists('inland_product_arrived_new_products');
    }
}
