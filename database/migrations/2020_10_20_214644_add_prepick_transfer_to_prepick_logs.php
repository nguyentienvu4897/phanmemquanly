<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPrepickTransferToPrepickLogs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('prepick_logs', function (Blueprint $table) {
            $table->unsignedBigInteger('prepick_transfer_id')->nullable();
            $table->foreign('prepick_transfer_id')->references('id')->on('prepick_transfers');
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
            $table->dropForeign(['prepick_transfer_id']);
            $table->dropcolumn('prepick_transfer_id');
        });
    }
}
