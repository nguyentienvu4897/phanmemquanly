<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdatePriceListValidDeliveryVehiclePayloadsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('price_list_valid_delivery_vehicle_payloads', function (Blueprint $table) {
            $table->renameColumn('approve_extra_price', 'extra_price');
        });

        Schema::table('price_list_valid_delivery_vehicle_payload_roads', function (Blueprint $table) {
            $table->renameColumn('approve_cost', 'cost');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
