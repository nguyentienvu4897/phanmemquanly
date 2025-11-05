<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePositionInventoryItemProductDetailResults extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('position_inventory_item_product_detail_results', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('position_inventory_item_product_detail_id');
            $table->unsignedBigInteger('position_inventory_item_product_company_id');
            $table->unsignedBigInteger('position_inventory_item_product_id');
            $table->unsignedBigInteger('position_inventory_item_id');
            $table->unsignedBigInteger('position_inventory_id');
            $table->float('qty', 12, 2)->default(0)->unsigned();
            $table->unsignedBigInteger('unit_id');
            $table->float('unit_coefficient')->default(1);
            $table->float('real_qty', 12, 2)->unsigned();
            $table->float('diff_qty', 12, 2)->default(0);
            $table->string('note')->nullable();
            $table->tinyInteger('status')->nullable();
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
        Schema::dropIfExists('position_inventory_item_product_detail_results');
    }
}
