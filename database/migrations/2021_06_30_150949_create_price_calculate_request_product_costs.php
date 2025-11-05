<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePriceCalculateRequestProductCosts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('price_calculate_request_product_costs', function (Blueprint $table) {
            $table->bigIncrements('id');

			$table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id', 'pcrpc_pcrp')->references('id')->on('price_calculate_request_products');

			$table->unsignedBigInteger('price_calculate_request_id');
            $table->foreign('price_calculate_request_id', 'pcrpc_pcr')->references('id')->on('price_calculate_requests');

			$table->unsignedBigInteger('cost_id');
            $table->foreign('cost_id')->references('id')->on('costs');

			$table->string('cost_name');

			$table->decimal('value', 10, 2)->nullable();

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
        Schema::dropIfExists('price_calculate_request_product_costs');
    }
}
