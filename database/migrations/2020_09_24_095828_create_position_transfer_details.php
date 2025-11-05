<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePositionTransferDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('position_transfer_details', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id')->references('id')->on('position_transfers');
            $table->unsignedBigInteger('product_id');
            $table->foreign('product_id')->references('id')->on('products');
            $table->unsignedBigInteger('unit_id');
            $table->foreign('unit_id')->references('id')->on('units');
            $table->integer('qty');
            $table->integer('transfer_qty');

            $table->unsignedBigInteger('from_position_id');
            $table->foreign('from_position_id')->references('id')->on('positions');
            $table->unsignedBigInteger('to_position_id');
            $table->foreign('to_position_id')->references('id')->on('positions');
            $table->unsignedBigInteger('from_lot_id');
            $table->foreign('from_lot_id')->references('id')->on('warehouse_import_lots');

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
        Schema::dropIfExists('position_transfer_details');
    }
}
