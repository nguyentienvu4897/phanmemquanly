<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRoadIdToOtherDeliveryTripsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('other_delivery_trips', function (Blueprint $table) {
            $table->integer('road_id')->nullable();
            $table->integer('payer_employee_id')->nullable();
            $table->boolean('payer_company')->default(false)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('other_delivery_trips', function (Blueprint $table) {
            $table->dropColumn('road_id');
            $table->dropColumn('payer_employee_id');
            $table->dropColumn('payer_company');
        });
    }
}
