<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterColumnStartPointOtherDeliveryTripsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('other_delivery_trips', function($table)
        {
            $table->string('start_point')->nullable()->change();
            $table->string('end_point')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('other_delivery_trips', function($table)
        {
            $table->string('start_point')->change();
            $table->string('end_point')->change();
        });
    }
}
