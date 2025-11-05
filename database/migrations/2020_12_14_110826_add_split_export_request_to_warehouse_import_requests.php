<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSplitExportRequestToWarehouseImportRequests extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('warehouse_import_requests', function (Blueprint $table) {
            $table->unsignedBigInteger('split_export_request_id')->nullable();
            $table->foreign('split_export_request_id', 'ser_wir')->references('id')->on('split_export_requests');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('warehouse_import_requests', function (Blueprint $table) {
            $table->dropForeign('ser_wir');
            $table->dropColumn('split_export_request_id');
        });
    }
}
