<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePriceCalculateResultProductPrices extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('price_calculate_result_product_prices', function (Blueprint $table) {
            $table->bigIncrements('id');

			$table->unsignedBigInteger('price_type_id');
            $table->foreign('price_type_id', 'pcrpp_pt')->references('id')->on('price_types');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id', 'pcrpp_pcrp')->references('id')->on('price_calculate_result_products');

            $table->decimal('price', 16, 2);
            $table->decimal('coefficient', 5, 2);
            $table->decimal('sale_max_percent', 5, 2);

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
        Schema::dropIfExists('price_calculate_result_product_prices');
    }
}
