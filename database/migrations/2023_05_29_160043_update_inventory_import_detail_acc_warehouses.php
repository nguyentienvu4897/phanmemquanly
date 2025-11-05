<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateInventoryImportDetailAccWarehouses extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inventory_import_detail_acc_warehouses', function (Blueprint $table) {
            $table->float('import_qty', 12, 2)->default(0);
            $table->float('import_price', 16, 2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inventory_import_detail_acc_warehouses', function (Blueprint $table) {
            $table->dropColumn('import_qty');
            $table->dropColumn('import_price');
        });
    }
}
