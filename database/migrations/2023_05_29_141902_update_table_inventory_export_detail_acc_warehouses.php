<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableInventoryExportDetailAccWarehouses extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inventory_export_detail_acc_warehouses', function (Blueprint $table) {
            $table->float('export_qty', 12, 2)->default(0);
            $table->float('export_price', 16, 2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inventory_export_detail_acc_warehouses', function (Blueprint $table) {
            $table->dropColumn('export_qty');
            $table->dropColumn('export_price');
        });
    }
}
