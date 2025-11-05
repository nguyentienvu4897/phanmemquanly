<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RenameWarehouseExportRequestIdInPrepickDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('prepick_details', function (Blueprint $table) {
            $table->renameColumn('warehouse_export_request_id', 'warehouse_prepick_request_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('prepick_details', function (Blueprint $table) {
            $table->renameColumn('warehouse_prepick_request_id', 'warehouse_export_request_id');
        });
    }
}
