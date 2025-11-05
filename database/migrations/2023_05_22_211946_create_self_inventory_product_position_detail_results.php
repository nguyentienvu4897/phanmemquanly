<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSelfInventoryProductPositionDetailResults extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('self_inventory_product_position_detail_results', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('self_inventory_product_position_detail_id');
            $table->bigInteger('self_inventory_product_position_id');
            $table->bigInteger('self_inventory_product_id');
            $table->bigInteger('self_inventory_id');
            $table->bigInteger('unit_id');
            $table->string('unit_name');
            $table->float('unit_coefficient', 12, 2)->default(1);
            $table->float('qty', 12, 2)->default(0);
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
        Schema::dropIfExists('self_inventory_product_position_detail_results');
    }
}
