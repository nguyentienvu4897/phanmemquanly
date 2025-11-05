<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddImportWarehouseToWarehouseExportRequests extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('warehouse_export_requests', function (Blueprint $table) {
            $table->unsignedBigInteger('import_warehouse_id')->nullable();
            $table->foreign('import_warehouse_id')->references('id')->on('warehouses');
            $table->unsignedBigInteger('import_warehouse_stocker_id')->nullable();
            $table->foreign('import_warehouse_stocker_id')->references('id')->on('employees');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('warehouse_export_requests', function (Blueprint $table) {
            $table->dropForeign(['import_warehouse_id']);
            $table->dropColumn('import_warehouse_id');
            $table->dropForeign(['import_warehouse_stocker_id']);
            $table->dropColumn('import_warehouse_stocker_id');
        });
    }
}
