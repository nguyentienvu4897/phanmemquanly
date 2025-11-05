<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterFieldInVehicles extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('vehicles', function (Blueprint $table) {
            $table->dropColumn('weight');
            $table->unsignedBigInteger('vehicle_category_id')->nullable();
            $table->foreign('vehicle_category_id')->references('id')->on('vehicle_categories');
            $table->unsignedBigInteger('vehicle_payload_id')->nullable();
            $table->foreign('vehicle_payload_id')->references('id')->on('vehicle_payloads');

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
            $table->string('weight');
            $table->dropForeign(['vehicle_category_id']);
            $table->dropColumn('vehicle_category_id');
            $table->dropForeign(['vehicle_payload_id']);
            $table->dropColumn('vehicle_payload_id');
        });
    }
}
