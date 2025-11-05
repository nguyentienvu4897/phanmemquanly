<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddExtraPriceToFinalDeliveryContractVehiclePayloadRoads extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('final_delivery_contract_vehicle_payload_roads', function (Blueprint $table) {
            $table->decimal('extra_price', 16, 2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('final_delivery_contract_vehicle_payload_roads', function (Blueprint $table) {
            $table->decimal('extra_price', 16, 2);
        });
    }
}
