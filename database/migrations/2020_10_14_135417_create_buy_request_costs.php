<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBuyRequestCosts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('buy_request_costs', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->string('name');
            $table->decimal('value', 16, 4);
            $table->string('attachment');
            $table->unsignedBigInteger('buy_request_id');
            $table->foreign('buy_request_id')->references('id')->on('buy_requests');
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
        Schema::dropIfExists('buy_request_costs');
    }
}
