<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddJoinExportRequestIdToWarehouseImports extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('warehouse_imports', function (Blueprint $table) {
            $table->unsignedBigInteger('join_export_request_id')->nullable();
            $table->foreign('join_export_request_id', 'jer_wi')->references('id')->on('join_export_requests');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('warehouse_imports', function (Blueprint $table) {
            $table->dropForeign(['join_export_request_id']);
            $table->dropColumn('join_export_request_id');
        });
    }
}
