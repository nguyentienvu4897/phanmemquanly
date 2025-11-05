<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePriceListValidDeliveryVehiclePayloadRoadsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('price_list_valid_delivery_vehicle_payload_roads', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('price_list_valid_delivery_vehicle_payload_id');
            $table->unsignedBigInteger('road_id');
            $table->decimal('km',10,2);
            $table->decimal('approve_cost',16,2);
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by');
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
        Schema::dropIfExists('price_list_valid_delivery_vehicle_payload_roads');
    }
}
