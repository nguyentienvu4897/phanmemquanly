<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateOtherDeliveryTripTableV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('other_delivery_trips', function (Blueprint $table) {
            $table->decimal('cost_need_allocation', 10, 2);
            $table->integer('vehicle_category_id');
            $table->integer('vehicle_payload_id');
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
