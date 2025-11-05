<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableTmpWarehouseExportLotsV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tmp_warehouse_export_lots', function (Blueprint $table) {
            $table->bigInteger('wr_service_contract_item_id')->nullable();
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
            $table->dropColumn('wr_service_contract_item_id');
        });
    }
}
