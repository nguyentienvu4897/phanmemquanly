<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBusinessTripCostToOtherDeliveryTripTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('other_delivery_trips', function (Blueprint $table) {
            $table->decimal('business_trip_cost',16)->after('toll_cost')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('other_delivery_trip', function (Blueprint $table) {
            //
        });
    }
}
