<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNotificationIdToOrderSummaries extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('order_summaries', function (Blueprint $table) {
            $table->unsignedBigInteger('order_notification_id')->nullable();
            $table->foreign('order_notification_id')->references('id')->on('order_notifications');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('order_summaries', function (Blueprint $table) {
            $table->dropForeign(['order_notification_id']);
            $table->dropColumn('order_notification_id');
        });
    }
}
