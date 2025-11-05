<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateAccountingInventoriesModeUpdateResult extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('accounting_inventories', function (Blueprint $table) {
            $table->text('attachments')->nullable();
        });

        Schema::table('accounting_inventory_products', function (Blueprint $table) {
            $table->float('real_inventory_qty')->default(0);
            $table->float('diff_inventory_position_qty')->default(0);
            $table->float('diff_stock_qty')->default(0);
        });

        Schema::table('accounting_inventory_product_positions', function (Blueprint $table) {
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
        Schema::table('accounting_inventories', function (Blueprint $table) {
            $table->dropColumn('attachments');
        });

        Schema::table('accounting_inventory_products', function (Blueprint $table) {
            $table->dropColumn('real_inventory_qty');
            $table->dropColumn('diff_inventory_position_qty');
            $table->dropColumn('diff_stock_qty');
        });
        Schema::table('accounting_inventory_product_positions', function (Blueprint $table) {
            $table->dropColumn('real_inventory_qty');
        });
    }
}
