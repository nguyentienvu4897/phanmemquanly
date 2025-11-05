<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductInfoUnitsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_info_units', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('unit_id');
            $table->integer('product_info_id');
            $table->tinyInteger('is_base');
            $table->decimal('unit_coefficient',12,2);
            $table->decimal('cost_price',16,2);
            $table->decimal('buy_price',16,2)->nullable();
            $table->double('sale_max_percent_coefficient',16,2);
            $table->double('liquidation_sale_max_percent',16,2)->nullable();
            $table->tinyInteger('according_base_price');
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
        Schema::dropIfExists('product_info_units');
    }
}
