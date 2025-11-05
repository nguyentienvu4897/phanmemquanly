<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTanPhatDeliveryVehiclePayloadRoads extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tan_phat_delivery_vehicle_payload_roads', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id', 'tpdvpr_tpdvp')->references('id')->on('tan_phat_delivery_vehicle_payloads');

            $table->unsignedBigInteger('tan_phat_delivery_id');
            $table->foreign('tan_phat_delivery_id', 'tpdvpr_tpd')->references('id')->on('tan_phat_deliveries');

            $table->unsignedBigInteger('road_id');
            $table->foreign('road_id')->references('id')->on('roads');

            $table->unsignedBigInteger('vehicle_category_id')->nullable();
            $table->foreign('vehicle_category_id', 'tpdvpr_vc')->references('id')->on('vehicle_categories');
            $table->unsignedBigInteger('vehicle_payload_id')->nullable();
            $table->foreign('vehicle_payload_id', 'tpdvpr_vp')->references('id')->on('vehicle_payloads');

            $table->decimal('km', 10, 2);
            $table->decimal('road_cost', 16, 2);
            $table->decimal('bribery_cost', 16, 2);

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
        Schema::dropIfExists('tan_phat_delivery_vehicle_payload_roads');
    }
}
