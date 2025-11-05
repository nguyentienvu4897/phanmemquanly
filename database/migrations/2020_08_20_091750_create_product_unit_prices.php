<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductUnitPrices extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_unit_prices', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('price_type_id');
            $table->foreign('price_type_id')->references('id')->on('price_types');
            $table->unsignedBigInteger('product_unit_id');
            $table->foreign('product_unit_id')->references('id')->on('product_units');
            $table->decimal('price', 16, 2);
            $table->decimal('coefficient', 5, 2);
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
        Schema::dropIfExists('product_unit_prices');
    }
}
