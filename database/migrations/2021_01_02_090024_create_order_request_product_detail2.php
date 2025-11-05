<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrderRequestProductDetail2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('order_request_product_detail2', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id')->references('id')->on('order_request_product2');

            $table->unsignedBigInteger('order_request2_id');
            $table->foreign('order_request2_id')->references('id')->on('order_request2');

            $table->unsignedBigInteger('customer_id');
            $table->foreign('customer_id')->references('id')->on('customers');
            $table->string('customer_name')->nullable();

            $table->decimal('qty', 10, 2);
            $table->decimal('adjusted_qty', 10, 2);
            $table->decimal('contract_qty', 10, 2)->default(0);
            $table->decimal('allocated_qty', 10, 2)->default(0);

            $table->date('date_needed');
            $table->string('note')->nullable();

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
        Schema::dropIfExists('order_request_product_detail2');
    }
}
