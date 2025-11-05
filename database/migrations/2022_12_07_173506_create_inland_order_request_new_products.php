<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInlandOrderRequestNewProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inland_order_request_new_products', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('parent_id');
            $table->bigInteger('root_order_request_product_id')->nullable();
            $table->integer('order_company_qty')->default(0);
            $table->bigInteger('unit_id');
            $table->string('unit_name')->nullable();
            $table->float('price', 16, 2)->default(0);
            $table->bigInteger('product_id');
            $table->bigInteger('model_id');
            $table->string('model_name')->nullable();
            $table->bigInteger('manufacture_id');
            $table->string('manufacture_name');
            $table->bigInteger('origin_id');
            $table->string('origin_name');
            $table->string('product_name');
            $table->string('code');
            $table->string('all_barcodes')->nullable();
            $table->integer('qty')->default(0);
            $table->integer('adjusted_qty')->default(0);
            $table->string('note')->nullable();
            $table->string('comment')->nullable();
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
        Schema::dropIfExists('inland_order_request_new_products');
    }
}
