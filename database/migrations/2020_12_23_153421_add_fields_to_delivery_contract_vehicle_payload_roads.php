<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToDeliveryContractVehiclePayloadRoads extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('delivery_contract_vehicle_payload_roads', function (Blueprint $table) {
            $table->unsignedBigInteger('vehicle_category_id')->nullable();
            $table->foreign('vehicle_category_id', 'dcvpr_vc')->references('id')->on('vehicle_categories');
            $table->unsignedBigInteger('vehicle_payload_id')->nullable();
            $table->foreign('vehicle_payload_id', 'dcvpr_vp')->references('id')->on('vehicle_payloads');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('delivery_contract_vehicle_payload_roads', function (Blueprint $table) {
            $table->dropForeign('dcvpr_vc');
            $table->dropColumn('vehicle_category_id');
            $table->dropForeign('dcvpr_vp');
            $table->dropColumn('vehicle_payload_id');
        });
    }
}
