<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStockPositionLogs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('stock_position_logs', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('stock_position_id');
            $table->foreign('stock_position_id')->references('id')->on('stock_positions');

            $table->integer('qty_before');
            $table->integer('change');
            $table->integer('qty_after');

            $table->unsignedBigInteger('warehouse_export_lot_detail_id')->nullable();
            $table->foreign('warehouse_export_lot_detail_id')->references('id')->on('warehouse_export_lot_details');

            $table->unsignedBigInteger('warehouse_import_lot_detail_id')->nullable();
            $table->foreign('warehouse_import_lot_detail_id')->references('id')->on('warehouse_import_lot_details');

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
        Schema::dropIfExists('stock_position_logs');
    }
}
