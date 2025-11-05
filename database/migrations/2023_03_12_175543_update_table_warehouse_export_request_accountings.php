<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableWarehouseExportRequestAccountings extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('warehouse_export_request_detail_accountings', function (Blueprint $table) {
            $table->float('export_prepick_qty', 12, 2)->default(0);
            $table->float('export_total_qty', 12, 2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('warehouse_export_request_accountings', function (Blueprint $table) {
            //
        });
    }
}
