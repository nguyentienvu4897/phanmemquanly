<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPrepickTransfer2ToPrepickLogs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('prepick_logs', function (Blueprint $table) {
            $table->unsignedBigInteger('prepick_transfer2_detail_id')->nullable();
            $table->foreign('prepick_transfer2_detail_id')->references('id')->on('prepick_transfer2_details');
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
            $table->dropForeign(['prepick_transfer2_detail_id']);
			$table->dropColumn('prepick_transfer2_detail_id');
        });
    }
}
