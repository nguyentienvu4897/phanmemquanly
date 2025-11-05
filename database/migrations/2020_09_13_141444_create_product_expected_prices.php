<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductExpectedPrices extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_expected_prices', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('unit_price_id');
            $table->foreign('unit_price_id')->references('id')->on('product_unit_prices');

            $table->decimal('price', 16, 2);
            $table->decimal('coefficient', 5, 2);
            $table->decimal('sale_max_percent', 5, 2)->nullable();

            $table->date('effect_date');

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
        Schema::dropIfExists('product_expected_prices');
    }
}
