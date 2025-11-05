<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnToPrepickLogs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('prepick_logs', function (Blueprint $table) {
            $table->unsignedBigInteger('prepick_extend_request_detail_id')->nullable();
            $table->foreign('prepick_extend_request_detail_id')->references('id')->on('prepick_extend_request_details');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('prepick_logs', function (Blueprint $table) {
            $table->dropForeign(['prepick_extend_request_detail_id']);
            $table->dropColumn('prepick_extend_request_detail_id');
        });
    }
}
