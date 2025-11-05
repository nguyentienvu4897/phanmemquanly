<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrderSummaryPayments extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('order_summary_payments', function (Blueprint $table) {
            $table->bigIncrements('id');

			$table->unsignedBigInteger('order_summary2_id')->nullable();
			$table->foreign('order_summary2_id')->references('id')->on('order_summary2');

			$table->integer('index');
            $table->decimal('percent', 5, 2);
            $table->decimal('amount', 16, 2);

            $table->string('payment_method');
			$table->string('payment_time')->nullable();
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
        Schema::dropIfExists('order_summary_payments');
    }
}
