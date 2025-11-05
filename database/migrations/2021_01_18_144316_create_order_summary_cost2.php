<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrderSummaryCost2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('order_summary_costs', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->string('name');
            $table->decimal('value', 16, 2);
            $table->unsignedBigInteger('order_summary2_id');
            $table->foreign('order_summary2_id')->references('id')->on('order_summary2');
            $table->unsignedBigInteger('cost_id');
            $table->foreign('cost_id')->references('id')->on('costs');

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
        Schema::dropIfExists('order_summary_cost2');
    }
}
