<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTmpProductUnitPrices extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tmp_product_unit_prices', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('price_type_id');
            $table->foreign('price_type_id')->references('id')->on('price_types');
            $table->unsignedBigInteger('tmp_product_unit_id');
            $table->foreign('tmp_product_unit_id')->references('id')->on('tmp_product_units');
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
        Schema::dropIfExists('tmp_product_unit_prices');
    }
}
