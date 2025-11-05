<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFinalDeliveryContractVehiclePayloadRoads extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('final_delivery_contract_vehicle_payload_roads', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('delivery_contract_id');
            $table->foreign('delivery_contract_id', 'fdcvpr_dc')->references('id')->on('delivery_contracts');

            $table->unsignedBigInteger('road_id');
            $table->foreign('road_id', 'fdcvpr_r')->references('id')->on('roads');

            $table->decimal('km', 10, 2);
            $table->decimal('cost', 16, 2);

            $table->unsignedBigInteger('vehicle_category_id');
            $table->foreign('vehicle_category_id', 'fdcvpr_vc')->references('id')->on('vehicle_categories');
            $table->unsignedBigInteger('vehicle_payload_id');
            $table->foreign('vehicle_payload_id', 'fdcvpr_vp')->references('id')->on('vehicle_payloads');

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
        Schema::dropIfExists('final_delivery_contract_vehicle_payload_roads');
    }
}
