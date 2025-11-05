<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateManufactureExpectPriceTypes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('manufacture_expect_price_types', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('price_type_id');
            $table->foreign('price_type_id')->references('id')->on('price_types');
            $table->unsignedBigInteger('manufacture_expect_price_id')->nullable();
            $table->foreign('manufacture_expect_price_id', 'mept_mep')->references('id')->on('manufacture_expect_prices');
            $table->decimal('change', 8, 2);
            $table->decimal('sale_max_percent', 8, 2);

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
        Schema::dropIfExists('manufacture_expect_price_types');
    }
}
