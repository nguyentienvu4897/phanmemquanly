<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrderSummary2Histories extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('order_summary2_histories', function (Blueprint $table) {
            $table->bigIncrements('id');
			$table->unsignedBigInteger('from_order_summary2_id');
			$table->foreign('from_order_summary2_id')->references('id')->on('order_summary2');
			$table->unsignedBigInteger('to_order_summary2_id');
			$table->foreign('to_order_summary2_id')->references('id')->on('order_summary2');
			$table->unsignedBigInteger('employee_id');
			$table->foreign('employee_id')->references('id')->on('employees');
			$table->unsignedBigInteger('product_id');
			$table->foreign('product_id')->references('id')->on('products');
			$table->string('product_name');
			$table->unsignedBigInteger('unit_id');
			$table->foreign('unit_id')->references('id')->on('units');
			$table->string('unit_name');
			$table->decimal('qty', 10, 2);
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
        Schema::dropIfExists('order_summary2_histories');
    }
}
