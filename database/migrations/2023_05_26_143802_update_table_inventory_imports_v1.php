<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableInventoryImportsV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inventory_imports', function (Blueprint $table) {
            if (!Schema::hasColumn('inventory_imports', 'warehouse_inventory_import_id')) {
                $table->bigInteger('warehouse_inventory_import_id')->after('id');
            }

            if (!Schema::hasColumn('inventory_imports', 'self_inventory_id')) {
                $table->bigInteger('self_inventory_id')->after('warehouse_inventory_import_id');
            }

            if (Schema::hasColumn('inventory_imports', 'inventory_id')) {
                $table->dropForeign(['inventory_id']);
                $table->dropColumn('inventory_id');
            }
            if (Schema::hasColumn('inventory_imports', 'inventory_detail_id')) {
                $table->dropForeign(['inventory_detail_id']);
                $table->dropColumn('inventory_detail_id');
            }
            if (Schema::hasColumn('inventory_imports', 'approver_id')) {
                $table->dropForeign(['approver_id']);
                $table->dropColumn('approver_id');
            }
            if (Schema::hasColumn('inventory_imports', 'approver_comment')) {
                $table->dropColumn('approver_comment');
            }
            if (Schema::hasColumn('inventory_imports', 'object_type')) {
                $table->dropColumn('object_type');
            }
            if (Schema::hasColumn('inventory_imports', 'approved_time')) {
                $table->dropColumn('approved_time');
            }
            if (Schema::hasColumn('inventory_imports', 'position_inventory_id')) {
                $table->dropForeign('ii_pi');
                $table->dropColumn('position_inventory_id');
            }
            if (Schema::hasColumn('inventory_imports', 'position_inventory_detail_id')) {
                $table->dropForeign('ii_piipd');
                $table->dropColumn('position_inventory_detail_id');
            }
        });

        Schema::table('inventory_import_details', function (Blueprint $table) {
            if (Schema::hasColumn('inventory_import_details', 'inventory_product_position_detail_id')) {
                $table->dropForeign('iid_ippd');
                $table->dropColumn('inventory_product_position_detail_id');
            }
            if (Schema::hasColumn('inventory_import_details', 'position_inventory_item_product_detail_id')) {
                $table->dropForeign('iid_piipd');
                $table->dropColumn('position_inventory_item_product_detail_id');
            }
            if (Schema::hasColumn('inventory_import_details', 'import_lot_id')) {
                $table->dropForeign(['import_lot_id']);
                $table->dropColumn('import_lot_id');
            }

            if (!Schema::hasColumn('inventory_import_details', 'self_inventory_result_id')) {
                $table->bigInteger('self_inventory_result_id')->nullable();
            }
        });

        Schema::create('inventory_import_detail_acc_warehouses', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('parent_id');
            $table->bigInteger('inventory_import_id');
            $table->bigInteger('accounting_warehouse_id');
            $table->float('qty', 12, 2)->default(0);
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inventory_imports', function (Blueprint $table) {
            $table->dropColumn('warehouse_inventory_import_id');
        });
        Schema::table('inventory_import_details', function (Blueprint $table) {
            $table->dropColumn('self_inventory_result_id');
        });
        Schema::dropIfExists('inventory_import_detail_acc_warehouses');
    }
}
