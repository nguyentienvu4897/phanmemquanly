<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductArrivedNotifyProductDetail2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_arrived_notify_product_detail2', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id')->references('id')->on('product_arrived_notify_product2');

            $table->unsignedBigInteger('product_arrived_notify2_id');
            $table->foreign('product_arrived_notify2_id', 'panpd_pan')->references('id')->on('product_arrived_notify2');

            $table->unsignedBigInteger('contract_detail_id')->nullable();
            $table->foreign('contract_detail_id', 'panpd_bcpd')->references('id')->on('buy_contract_product_detail2');

            $table->unsignedBigInteger('buy_contract2_id')->nullable();
            $table->foreign('buy_contract2_id', 'panpd_bc')->references('id')->on('buy_contract2');

            $table->unsignedBigInteger('product_id');
            $table->foreign('product_id')->references('id')->on('products');

            $table->unsignedBigInteger('unit_id');
            $table->foreign('unit_id')->references('id')->on('units');

            $table->decimal('qty', 10, 2);

            $table->unsignedBigInteger('customer_id')->nullable();
            $table->foreign('customer_id')->references('id')->on('customers');
            $table->string('customer_name')->nullable();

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
        Schema::dropIfExists('product_arrived_notify_product_detail2');
    }
}
