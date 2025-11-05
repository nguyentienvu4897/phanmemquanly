<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterForeignInDeliveryTrips extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('delivery_trips', function (Blueprint $table) {
            $table->dropForeign(['company_driver_id']);
            $table->foreign('company_driver_id')->references('id')->on('employee_infos');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('delivery_trips', function (Blueprint $table) {
            $table->dropForeign(['company_driver_id']);
            $table->foreign('company_driver_id')->references('id')->on('employees');
        });
    }
}
