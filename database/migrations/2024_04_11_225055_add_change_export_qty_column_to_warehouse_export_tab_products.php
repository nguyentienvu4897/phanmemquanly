<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddChangeExportQtyColumnToWarehouseExportTabProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('warehouse_export_tab_products', function (Blueprint $table) {
            $table->unsignedBigInteger('export_unit_id')->nullable();
            $table->decimal('export_qty', 10, 2)->nullable();
            $table->decimal('export_request_qty', 10, 2)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('warehouse_export_tab_products', function (Blueprint $table) {
            $table->dropColumn('export_unit_id');
            $table->dropColumn('export_qty');
            $table->dropColumn('export_request_qty');
        });
    }
}
