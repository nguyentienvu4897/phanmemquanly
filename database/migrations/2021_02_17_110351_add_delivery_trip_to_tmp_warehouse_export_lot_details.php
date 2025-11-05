<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDeliveryTripToTmpWarehouseExportLotDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tmp_warehouse_export_lot_details', function (Blueprint $table) {
            $table->unsignedBigInteger('delivery_trip_id')->nullable();
            $table->foreign('delivery_trip_id')->references('id')->on('delivery_trips');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tmp_warehouse_export_lot_details', function (Blueprint $table) {
            $table->dropForeign(['delivery_trip_id']);
            $table->dropColumn('delivery_trip_id');
        });
    }
}
