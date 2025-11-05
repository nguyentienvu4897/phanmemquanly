<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddProductVersionToProductPriceHistoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_price_histories', function (Blueprint $table) {
            $table->unsignedBigInteger('product_version_id')->nullable();
            $table->foreign('product_version_id')->references('id')->on('product_versions');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_price_histories', function (Blueprint $table) {
            //
        });
    }
}
