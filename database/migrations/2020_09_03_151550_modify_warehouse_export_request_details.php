<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyWarehouseExportRequestDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('warehouse_export_request_details', function (Blueprint $table) {
            $table->integer('export_prepick_qty')->nullable();
            $table->integer('export_total_qty')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('warehouse_export_request_details', function (Blueprint $table) {
            $table->dropColumn('export_prepick_qty');
            $table->dropColumn('export_total_qty');
        });
    }
}
