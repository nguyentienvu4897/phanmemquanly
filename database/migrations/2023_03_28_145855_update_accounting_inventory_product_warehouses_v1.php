<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateAccountingInventoryProductWarehousesV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('accounting_inventory_product_warehouses', function (Blueprint $table) {
            $table->float('diff_qty')->default(0);
            $table->float('real_inventory_qty')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('accounting_inventory_product_warehouses', function (Blueprint $table) {
            $table->dropColumn('diff_qty');
            $table->dropColumn('real_inventory_qty');
        });
    }
}
