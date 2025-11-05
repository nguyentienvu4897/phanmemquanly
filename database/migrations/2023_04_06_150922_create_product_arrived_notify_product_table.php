<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductArrivedNotifyProductTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_arrived_notify_products', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('product_arrived_notify_id');
            $table->bigInteger('inland_buy_contract_product_id');
            $table->bigInteger('product_id');
            $table->string('product_code')->nullable();
            $table->string('product_name')->nullable();
            $table->bigInteger('model_id')->nullable();
            $table->string('model_name')->nullable();
            $table->bigInteger('unit_id');
            $table->string('unit_name')->nullable();
            $table->float('qty')->default(0);
            $table->float('qty_arrived')->default(0);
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
        Schema::dropIfExists('product_arrived_notify_products');
    }
}
