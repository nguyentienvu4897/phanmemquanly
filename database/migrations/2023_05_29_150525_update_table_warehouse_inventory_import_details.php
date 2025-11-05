<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableWarehouseInventoryImportDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('warehouse_inventory_import_details', function (Blueprint $table) {
            $table->float('unit_coefficient')->default(1);
            $table->float('import_qty', 12, 2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('warehouse_inventory_import_details', function (Blueprint $table) {
            $table->dropColumn('unit_coefficient');
            $table->dropColumn('import_qty');
        });
    }
}
