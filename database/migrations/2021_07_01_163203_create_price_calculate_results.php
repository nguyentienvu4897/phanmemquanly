<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePriceCalculateResults extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('price_calculate_results', function (Blueprint $table) {
            $table->bigIncrements('id');

			$table->unsignedBigInteger('price_asking_request_id');
            $table->foreign('price_asking_request_id')->references('id')->on('price_asking_requests');

			$table->unsignedBigInteger('price_calculate_request_id');
            $table->foreign('price_calculate_request_id')->references('id')->on('price_calculate_requests');

			$table->unsignedBigInteger('price_calculate_id');
            $table->foreign('price_calculate_id')->references('id')->on('price_calculates');

			$table->unsignedBigInteger('requester_id');
            $table->foreign('requester_id')->references('id')->on('employees');

			$table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('created_by')->references('id')->on('employees');
            $table->foreign('updated_by')->references('id')->on('employees');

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
        Schema::dropIfExists('price_calculate_results');
    }
}
