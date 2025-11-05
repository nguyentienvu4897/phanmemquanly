<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDeliveryContractVehiclePayloads extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('delivery_contract_vehicle_payloads', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id')->references('id')->on('delivery_contract_vehicles');

            $table->unsignedBigInteger('delivery_contract_id');
            $table->foreign('delivery_contract_id', 'dcvp_dc')->references('id')->on('delivery_contracts');

            $table->unsignedBigInteger('vehicle_payload_id');
            $table->foreign('vehicle_payload_id')->references('id')->on('vehicle_payloads');

            $table->decimal('extra_price', 16, 2);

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
        Schema::dropIfExists('delivery_contract_vehicle_payloads');
    }
}
