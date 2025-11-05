<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPositionTransferDetailIdToStockPositionLogs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('stock_position_logs', function (Blueprint $table) {
            $table->unsignedBigInteger('position_transfer_detail_id')->nullable();
            $table->foreign('position_transfer_detail_id')->references('id')->on('position_transfer_details');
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
            $table->dropForeign(['position_transfer_detail_id']);
            $table->dropColumn('position_transfer_detail_id');
        });
    }
}
