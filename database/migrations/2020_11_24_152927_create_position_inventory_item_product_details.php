<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePositionInventoryItemProductDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('position_inventory_item_product_details', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id')->references('id')->on('position_inventory_item_products');

            $table->unsignedBigInteger('import_lot_id');
            $table->foreign('import_lot_id')->references('id')->on('warehouse_import_lots');
            $table->string('lot_number');
            $table->decimal('qty', 12, 2);
            $table->decimal('real_qty', 12, 2);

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
        Schema::dropIfExists('position_inventory_item_product_details');
    }
}
