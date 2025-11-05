<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeColumnToProductPricesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_prices', function (Blueprint $table) {
            $table->decimal('coefficient', 4, 2)->nullable()->change();
            $table->decimal('recipe_price', 16, 4)->nullable()->change();
            $table->decimal('price', 16, 4)->nullable()->change();
            $table->date('launch_date')->nullable()->change();
            $table->integer('price_type')->nullable()->change();
            $table->decimal('sale_max_percent', 4, 2)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_prices', function (Blueprint $table) {
            //
        });
    }
}
