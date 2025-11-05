<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInlandOrderSummaryNewNotifications extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inland_order_summary_new_notifications', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('inland_order_summary_new_id');
            $table->bigInteger('inland_order_notification_new_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('inland_order_summary_new_notifications');
    }
}
