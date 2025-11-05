<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTmpProductPrices extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tmp_product_prices', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('status');
            $table->decimal('coefficient', 4, 2);
            $table->decimal('recipe_price', 16, 4);
            $table->decimal('price', 16, 4);
            $table->unsignedBigInteger('product_id')->nullable();
            $table->date('launch_date')->nullable();
            $table->integer('price_type');
            $table->decimal('sale_max_percent', 4, 2);
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->foreign('product_id')->references('id')->on('tmp_products');
            $table->foreign('created_by')->references('id')->on('employees');
            $table->foreign('updated_by')->references('id')->on('employees');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tmp_product_prices');
    }
}
