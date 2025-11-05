<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableWarehouseExportRequestDetailsV3 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('warehouse_export_request_details', function (Blueprint $table) {
            $table->float('export_hold_qty', 16, 2)->default(0)->after('export_prepick_qty');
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
            $table->dropColumn('export_hold_qty');
        });
    }
}
