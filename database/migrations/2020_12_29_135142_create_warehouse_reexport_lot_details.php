<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWarehouseReexportLotDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('warehouse_reexport_lot_details', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id')->references('id')->on('warehouse_reexport_lots');
            $table->unsignedBigInteger('warehouse_import_lot_detail_id');
            $table->foreign('warehouse_import_lot_detail_id', 'wild_wrld')->references('id')->on('warehouse_import_lot_details');
            $table->unsignedBigInteger('product_id');
            $table->foreign('product_id')->references('id')->on('products');
            $table->string('product_name');
            $table->integer('qty');
            $table->unsignedBigInteger('position_id');
            $table->foreign('position_id')->references('id')->on('positions');
            $table->string('position_code');
            $table->string('unit_name');
            $table->unsignedBigInteger('import_lot_id');
            $table->foreign('import_lot_id')->references('id')->on('warehouse_import_lots');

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
        Schema::dropIfExists('warehouse_reexport_lot_details');
    }
}
