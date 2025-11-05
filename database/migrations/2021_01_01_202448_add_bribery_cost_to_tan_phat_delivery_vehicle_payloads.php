<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBriberyCostToTanPhatDeliveryVehiclePayloads extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tan_phat_delivery_vehicle_payloads', function (Blueprint $table) {
            $table->decimal('bribery_cost', 16, 2)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tan_phat_delivery_vehicle_payloads', function (Blueprint $table) {
            $table->dropColumn('bribery_cost');
        });
    }
}
