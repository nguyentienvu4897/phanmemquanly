<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSplitExportRequestToWarehouseExportRequests extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('warehouse_export_requests', function (Blueprint $table) {
            $table->unsignedBigInteger('split_export_request_id')->nullable();
            $table->foreign('split_export_request_id', 'ser_wer')->references('id')->on('split_export_requests');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('warehouse_export_requests', function (Blueprint $table) {
            $table->dropForeign('ser_wer');
            $table->dropColumn('split_export_request_id');
        });
    }
}
