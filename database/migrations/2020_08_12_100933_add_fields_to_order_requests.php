<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToOrderRequests extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('order_requests', function (Blueprint $table) {
            $table->unsignedBigInteger('manufacture_id');
            $table->foreign('manufacture_id')->references('id')->on('manufactures');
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
        Schema::table('order_requests', function (Blueprint $table) {
            $table->dropForeign(['manufacture_id']);
            $table->dropColumn('manufacture_id');
            $table->dropForeign(['order_notification_id']);
            $table->dropColumn('order_notification_id');
        });
    }
}
