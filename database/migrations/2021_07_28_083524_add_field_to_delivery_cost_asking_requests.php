<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldToDeliveryCostAskingRequests extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('delivery_cost_asking_requests', function (Blueprint $table) {
            $table->dateTime('received_time')->nullable();
			$table->unsignedBigInteger('manufacture_id')->nullable();
            $table->foreign('manufacture_id')->references('id')->on('manufactures');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('delivery_cost_asking_requests', function (Blueprint $table) {
            $table->dropColumn('received_time');
			$table->dropForeign(['manufacture_id']);
			$table->dropColumn('manufacture_id');
        });
    }
}
