<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableOrderRequestDetailHistoryV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('order_request_detail_histories', function (Blueprint $table) {
            $table->dropColumn('order_request_detail2_id');
            $table->bigInteger('root_order_request_detail_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('order_request_detail_histories', function (Blueprint $table) {
            $table->bigInteger('order_request_detail2_id');
            $table->dropColumn('root_order_request_detail_id');
        });
    }
}
