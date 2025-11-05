<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrderShippings extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('order_shippings', function (Blueprint $table) {
            $table->bigIncrements('id');

			$table->unsignedBigInteger('order_summary2_id')->nullable();
			$table->foreign('order_summary2_id')->references('id')->on('order_summary2');
			$table->unsignedBigInteger('buy_contract2_id')->nullable();
			$table->foreign('buy_contract2_id')->references('id')->on('buy_contract2');
			$table->unsignedBigInteger('condition_id')->nullable();
			$table->foreign('condition_id')->references('id')->on('shipping_conditions');
			$table->unsignedBigInteger('start_port_id')->nullable();
			$table->foreign('start_port_id')->references('id')->on('ports');
			$table->unsignedBigInteger('end_port_id')->nullable();
			$table->foreign('end_port_id')->references('id')->on('ports');
			$table->string('address')->nullable();
			$table->date('time')->nullable();
			$table->integer('method')->nullable();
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
        Schema::dropIfExists('order_shippings');
    }
}
