<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTanPhatDeliveryVehiclePayloads extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tan_phat_delivery_vehicle_payloads', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id')->references('id')->on('tan_phat_delivery_vehicles');

            $table->unsignedBigInteger('tan_phat_delivery_id');
            $table->foreign('tan_phat_delivery_id', 'tpdvp_tpd')->references('id')->on('tan_phat_deliveries');

            $table->unsignedBigInteger('vehicle_payload_id');
            $table->foreign('vehicle_payload_id')->references('id')->on('vehicle_payloads');

            $table->decimal('driver_salary', 16, 2);
            $table->decimal('fuel', 16, 2);
            $table->decimal('depreciation', 16, 2);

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
        Schema::dropIfExists('tan_phat_delivery_vehicle_payloads');
    }
}
