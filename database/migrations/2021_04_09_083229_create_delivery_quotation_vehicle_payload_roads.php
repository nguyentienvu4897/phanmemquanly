<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDeliveryQuotationVehiclePayloadRoads extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('delivery_quotation_vehicle_payload_roads', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id', 'qcvpr_dqvp')->references('id')->on('delivery_quotation_vehicle_payloads');

            $table->unsignedBigInteger('delivery_quotation_id');
            $table->foreign('delivery_quotation_id', 'dqvpr_dq')->references('id')->on('delivery_quotations');

            $table->unsignedBigInteger('road_id');
            $table->foreign('road_id')->references('id')->on('roads');

            $table->decimal('km', 10, 2);

            $table->unsignedBigInteger('vehicle_category_id');
            $table->foreign('vehicle_category_id', 'dqvpr_vc')->references('id')->on('vehicle_categories');
            $table->unsignedBigInteger('vehicle_payload_id');
            $table->foreign('vehicle_payload_id', 'qcvpr_vp')->references('id')->on('vehicle_payloads');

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
        Schema::dropIfExists('delivery_quotation_vehicle_payload_roads');
    }
}
