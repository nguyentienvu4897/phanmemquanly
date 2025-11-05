<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateWarehouseInventoryExportDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('warehouse_inventory_export_details', function (Blueprint $table) {
            $table->float('export_qty', 12, 2)->default(0);
            $table->float('unit_coefficient', 12, 2)->default(1);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('warehouse_inventory_export_details', function (Blueprint $table) {
            $table->dropColumn('export_qty');
            $table->dropColumn('unit_coefficient');
        });
    }
}
