<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableInventoryExportsV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inventory_exports', function (Blueprint $table) {
            if (!Schema::hasColumn('inventory_exports', 'warehouse_inventory_export_id')) {
                $table->bigInteger('warehouse_inventory_export_id')->after('id');
            }
            if (!Schema::hasColumn('inventory_exports', 'department_id')) {
                $table->bigInteger('department_id')->after('company_id');
            }
            if (!Schema::hasColumn('inventory_exports', 'employee_created_request_id')) {
                $table->bigInteger('employee_created_request_id');
            }

            if (!Schema::hasColumn('inventory_exports', 'self_inventory_id')) {
                $table->bigInteger('self_inventory_id')->after('warehouse_inventory_export_id');
            }

            if (Schema::hasColumn('inventory_exports', 'inventory_id')) {
                $table->dropForeign(['inventory_id']);
                $table->dropColumn('inventory_id');
            }
            if (Schema::hasColumn('inventory_exports', 'inventory_detail_id')) {
                $table->dropForeign(['inventory_detail_id']);
                $table->dropColumn('inventory_detail_id');
            }
            if (Schema::hasColumn('inventory_exports', 'approver_id')) {
                $table->dropForeign(['approver_id']);
                $table->dropColumn('approver_id');
            }
            if (Schema::hasColumn('inventory_exports', 'approver_comment')) {
                $table->dropColumn('approver_comment');
            }
            if (Schema::hasColumn('inventory_exports', 'object_type')) {
                $table->dropColumn('object_type');
            }
            if (Schema::hasColumn('inventory_exports', 'approved_time')) {
                $table->dropColumn('approved_time');
            }
            if (Schema::hasColumn('inventory_exports', 'position_inventory_id')) {
                $table->dropForeign('ie_pi');
                $table->dropColumn('position_inventory_id');
            }
            if (Schema::hasColumn('inventory_exports', 'position_inventory_detail_id')) {
                $table->dropForeign('ie_piipd');
                $table->dropColumn('position_inventory_detail_id');
            }

        });

        Schema::table('inventory_export_details', function (Blueprint $table) {
            if (Schema::hasColumn('inventory_export_details', 'inventory_product_position_detail_id')) {
                $table->dropForeign('ied_ippd');
                $table->dropColumn('inventory_product_position_detail_id');
            }
            if (Schema::hasColumn('inventory_export_details', 'position_inventory_item_product_detail_id')) {
                $table->dropForeign('ied_piipd');
                $table->dropColumn('position_inventory_item_product_detail_id');
            }
            if (Schema::hasColumn('inventory_export_details', 'import_lot_id')) {
                $table->dropForeign(['import_lot_id']);
                $table->dropColumn('import_lot_id');
            }

            if (!Schema::hasColumn('inventory_export_details', 'self_inventory_result_id')) {
                $table->bigInteger('self_inventory_result_id')->nullable();
            }
            if (!Schema::hasColumn('inventory_exports', 'price')) {
                $table->float('price', 16, 2)->default(0);
            }
        });

        Schema::create('inventory_export_detail_acc_warehouses', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('parent_id');
            $table->bigInteger('inventory_export_id');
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
        Schema::table('inventory_exports', function (Blueprint $table) {
            $table->dropColumn('warehouse_inventory_export_id');
        });
        Schema::table('inventory_export_details', function (Blueprint $table) {
            $table->dropColumn('self_inventory_result_id');
            $table->dropColumn('price');
        });
        Schema::dropIfExists('inventory_export_detail_acc_warehouses');
    }
}
