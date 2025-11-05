<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableOrderRequest2V4 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('order_request2', function (Blueprint $table) {
            $table->dropForeign(['order_notification2_id']);
        });

        Schema::table('order_request2', function (Blueprint $table) {
            $table->unsignedBigInteger('order_notification2_id')->nullable()->change();
            $table->bigInteger('stock_entry_flowable_id')->nullable();
            $table->string('stock_entry_flowable_type')->nullable();
            $table->string('stock_entry_flowable_code')->nullable();
            $table->tinyInteger('type')->default(1);

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('order_request2', function (Blueprint $table) {
            $table->unsignedBigInteger('order_notification2_id')->nullable()->change();
            $table->foreign('order_notification2_id')->references('id')->on('order_notification2');
            $table->dropColumn('stock_entry_flowable_id');
            $table->dropColumn('stock_entry_flowable_type');
            $table->dropColumn('stock_entry_flowable_code');
            $table->dropColumn('type');
        });
    }
}
