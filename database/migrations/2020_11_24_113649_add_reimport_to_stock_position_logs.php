<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddReimportToStockPositionLogs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('stock_position_logs', function (Blueprint $table) {
            $table->unsignedBigInteger('warehouse_reimport_lot_detail_id')->nullable();
            $table->foreign('warehouse_reimport_lot_detail_id')->references('id')->on('warehouse_reimport_lot_details');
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
            $table->dropForeign(['warehouse_reimport_lot_detail_id']);
            $table->dropColumn('warehouse_reimport_lot_detail_id');
        });
    }
}
