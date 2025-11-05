<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToVehiclesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('vehicles', function (Blueprint $table) {
            $table->unsignedBigInteger('vehicle_manufact_id')->nullable();
            $table->unsignedBigInteger('vehicle_brand_id')->nullable();
            $table->unsignedBigInteger('vehicle_model_id')->nullable();
            $table->unsignedBigInteger('license_plate_id')->nullable();
            $table->foreign('vehicle_manufact_id')->references('id')->on('vehicle_manufacts');
            $table->foreign('vehicle_brand_id')->references('id')->on('vehicle_brands');
            $table->foreign('vehicle_model_id')->references('id')->on('vehicle_models');
            $table->foreign('license_plate_id')->references('id')->on('license_plates');
            $table->dropColumn('license_plates');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('vehicles', function (Blueprint $table) {
            $table->dropForeign(['vehicle_manufact_id']);
            $table->dropForeign(['vehicle_brand_id']);
            $table->dropForeign(['vehicle_model_id']);
            $table->dropForeign(['license_plate_id']);
            $table->dropColumn('vehicle_manufact_id');
            $table->dropColumn('vehicle_brand_id');
            $table->dropColumn('vehicle_model_id');
            $table->dropColumn('license_plate_id');
            $table->string('license_plates');
        });
    }
}
