<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccountingStockLogs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('accounting_stock_logs', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('stock_id');
            $table->foreign('stock_id')->references('id')->on('stocks');

            $table->integer('qty_before');
            $table->integer('change');
            $table->integer('qty_after');

            $table->unsignedBigInteger('warehouse_export_lot_id')->nullable();
            $table->foreign('warehouse_export_lot_id')->references('id')->on('warehouse_export_lots');

            $table->unsignedBigInteger('warehouse_import_lot_id')->nullable();
            $table->foreign('warehouse_import_lot_id')->references('id')->on('warehouse_import_lots');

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
        Schema::dropIfExists('accounting_stock_logs');
    }
}
