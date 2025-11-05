<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddExportUnitToTmpWarehouseExportLots extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tmp_warehouse_export_lots', function (Blueprint $table) {
            $table->unsignedBigInteger('export_unit_id')->nullable();
            $table->foreign('export_unit_id')->references('id')->on('units');
            $table->decimal('export_unit_coefficient', 10, 2)->nullable();
            $table->decimal('export_unit_qty', 10, 2)->nullable();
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
            $table->dropForeign(['export_unit_id']);
            $table->dropColumn('export_unit_id');
            $table->dropColumn('export_unit_coefficient');
            $table->dropColumn('export_unit_qty');
        });
    }
}
