<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePriceCalculateProductPrices extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('price_calculate_product_prices', function (Blueprint $table) {
            $table->bigIncrements('id');

			$table->unsignedBigInteger('price_type_id');
            $table->foreign('price_type_id')->references('id')->on('price_types');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id', 'pcpp_pcp')->references('id')->on('price_calculate_products');

			$table->unsignedBigInteger('price_calculate_id');
            $table->foreign('price_calculate_id', 'pcpp_pc')->references('id')->on('price_calculates');

			$table->unsignedBigInteger('price_calculate_request_product_id');
            $table->foreign('price_calculate_request_product_id', 'pcpp_pcrp')->references('id')->on('price_calculate_request_products');

			$table->unsignedBigInteger('price_asking_request_product_id');
            $table->foreign('price_asking_request_product_id', 'pcpp_parp')->references('id')->on('price_asking_request_products');

            $table->decimal('price', 16, 2)->nullable();
            $table->decimal('coefficient', 5, 2)->nullable();
            $table->decimal('sale_max_percent', 5, 2)->nullable();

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
        Schema::dropIfExists('price_calculate_product_prices');
    }
}
