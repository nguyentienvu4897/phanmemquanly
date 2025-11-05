<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePriceCalculateProductExpectedPrices extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('price_calculate_product_expected_prices', function (Blueprint $table) {
            $table->bigIncrements('id');

			$table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id', 'pcpep_pcpp')->references('id')->on('price_calculate_product_prices');

			$table->unsignedBigInteger('price_calculate_id');
            $table->foreign('price_calculate_id', 'pcpep_pc')->references('id')->on('price_calculates');

			$table->decimal('price', 16, 2)->nullable();
            $table->decimal('coefficient', 5, 2)->nullable();
            $table->decimal('sale_max_percent', 5, 2)->nullable();

            $table->date('effect_date')->nullable();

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
        Schema::dropIfExists('price_calculate_product_expected_prices');
    }
}
