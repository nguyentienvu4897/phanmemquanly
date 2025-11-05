<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddInventoryToStockPositionLogs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('stock_position_logs', function (Blueprint $table) {
            $table->unsignedBigInteger('inventory_export_detail_id')->nullable();
            $table->foreign('inventory_export_detail_id')->references('id')->on('inventory_export_details');
            $table->unsignedBigInteger('inventory_import_detail_id')->nullable();
            $table->foreign('inventory_import_detail_id')->references('id')->on('inventory_import_details');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('stock_position_logs', function (Blueprint $table) {
            $table->dropForeign(['inventory_export_detail_id']);
            $table->dropColumn('inventory_export_detail_id');
            $table->dropForeign(['inventory_import_detail_id']);
            $table->dropColumn('inventory_import_detail_id');
        });
    }
}
