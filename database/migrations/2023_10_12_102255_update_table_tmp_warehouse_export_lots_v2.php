<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableTmpWarehouseExportLotsV2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tmp_warehouse_export_lots', function (Blueprint $table) {
            $table->float('request_qty', 12, 2)->default(0)->change();
            $table->float('qty', 12, 2)->default(0)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tmp_warehouse_export_lots', function (Blueprint $table) {
            //
        });
    }
}
