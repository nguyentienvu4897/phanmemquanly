<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableWarehouseImportLotV4 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('warehouse_import_lots', function (Blueprint $table) {
            $table->bigInteger('warehouse_inventory_import_detail_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('warehouse_import_lots', function (Blueprint $table) {
            $table->dropColumn('warehouse_inventory_import_detail_id');
        });
    }
}
