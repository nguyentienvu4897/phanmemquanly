<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableProductArrivedNotifyProduct2V1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_arrived_notify_product2', function (Blueprint $table) {
            $table->dropColumn('expected_time');
            $table->string('pi_number');
            $table->dateTime('pi_date');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_arrived_notify_product2', function (Blueprint $table) {
            $table->dateTime('expected_time');
            $table->dateTime('pi_number');
            $table->dateTime('pi_date');
        });
    }
}
