<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDeliveryContractVehiclePayloadRoads extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('delivery_contract_vehicle_payload_roads', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id', 'dcvpr_dcvp')->references('id')->on('delivery_contract_vehicle_payloads');

            $table->unsignedBigInteger('delivery_contract_id');
            $table->foreign('delivery_contract_id', 'dcvpr_dc')->references('id')->on('delivery_contracts');

            $table->unsignedBigInteger('road_id');
            $table->foreign('road_id')->references('id')->on('roads');

            $table->decimal('km', 10, 2);
            $table->decimal('cost', 16, 2);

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
        Schema::dropIfExists('delivery_contract_vehicle_payload_roads');
    }
}
