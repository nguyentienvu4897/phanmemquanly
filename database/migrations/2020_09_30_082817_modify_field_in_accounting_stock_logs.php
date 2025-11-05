<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyFieldInAccountingStockLogs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('accounting_stock_logs', function (Blueprint $table) {
            $table->unsignedBigInteger('product_import_detail_id')->nullable();
            $table->foreign('product_import_detail_id')->references('id')->on('product_import_details');
            $table->unsignedBigInteger('product_export_detail_id')->nullable();
            $table->foreign('product_export_detail_id')->references('id')->on('product_export_details');
            $table->dropForeign(['warehouse_import_lot_id']);
            $table->dropColumn('warehouse_import_lot_id');
            $table->dropForeign(['warehouse_export_lot_id']);
            $table->dropColumn('warehouse_export_lot_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('accounting_stock_logs', function (Blueprint $table) {
            $table->unsignedBigInteger('warehouse_import_lot_id')->nullable();
            $table->foreign('warehouse_import_lot_id')->references('id')->on('warehouse_import_lots');
            $table->unsignedBigInteger('warehouse_export_lot_id')->nullable();
            $table->foreign('warehouse_export_lot_id')->references('id')->on('warehouse_export_lots');
            $table->dropForeign(['product_import_detail_id']);
            $table->dropColumn('product_import_detail_id');
            $table->dropForeign(['product_export_detail_id']);
            $table->dropColumn('product_export_detail_id');
        });
    }
}
