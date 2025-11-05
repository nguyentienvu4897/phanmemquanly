<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDeliveryQuotationVehiclePayloads extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('delivery_quotation_vehicle_payloads', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id')->references('id')->on('delivery_quotation_vehicles');

            $table->unsignedBigInteger('delivery_quotation_id');
            $table->foreign('delivery_quotation_id', 'dqvp_dq')->references('id')->on('delivery_quotations');

            $table->unsignedBigInteger('vehicle_payload_id');
            $table->foreign('vehicle_payload_id')->references('id')->on('vehicle_payloads');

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
        Schema::dropIfExists('delivery_quotation_vehicle_payloads');
    }
}
