<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeFieldsInWarehouseExportLots extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('warehouse_export_lots', function (Blueprint $table) {
            $table->decimal('unit_coefficient', 12, 2)->change();
            $table->decimal('request_qty', 12, 2)->change();
            $table->decimal('qty', 12, 2)->change();
            $table->decimal('export_qty', 12, 2)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('warehouse_export_lots', function (Blueprint $table) {
            $table->integer('unit_coefficient')->change();
            $table->integer('request_qty')->change();
            $table->integer('qty')->change();
            $table->integer('export_qty')->change();
        });
    }
}
