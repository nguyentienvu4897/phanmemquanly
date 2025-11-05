<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccountingWarehousesV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('accounting_warehouses', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('warehouse_id');
            $table->foreign('warehouse_id')->references('id')->on('warehouses');

            $table->string('code');
            $table->string('name');
            $table->string('address')->nullable();
            $table->string('description')->nullable();
            $table->unsignedBigInteger('company_id');
            $table->foreign('company_id')->references('id')->on('companies');

            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('created_by')->references('id')->on('employees');
            $table->foreign('updated_by')->references('id')->on('employees');
            $table->timestamps();
        });

        Schema::create('accounting_stocks', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('accounting_warehouse_id');
            $table->foreign('accounting_warehouse_id')->references('id')->on('accounting_warehouses');

            $table->unsignedBigInteger('stock_id');
            $table->foreign('stock_id')->references('id')->on('stocks');

            $table->unsignedBigInteger('product_id');
            $table->foreign('product_id')->references('id')->on('products');

            $table->bigInteger('qty')->default(0);
            $table->bigInteger('prepick_qty')->default(0);

            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('created_by')->references('id')->on('employees');
            $table->foreign('updated_by')->references('id')->on('employees');

            $table->timestamps();
        });

        Schema::table('accounting_stock_logs', function (Blueprint $table) {
            $table->dropForeign(['stock_id']);
            $table->dropForeign(['product_import_detail_id']);
            $table->dropForeign(['product_export_detail_id']);
            $table->dropForeign(['beginning_stock_id']);
            $table->dropForeign(['inventory_export_detail_id']);
            $table->dropForeign(['inventory_import_detail_id']);
        });

        Schema::table('accounting_stock_logs', function (Blueprint $table) {
            $table->dropColumn('stock_id');
            $table->dropColumn('product_import_detail_id');
            $table->dropColumn('product_export_detail_id');
            $table->dropColumn('beginning_stock_id');
            $table->dropColumn('inventory_export_detail_id');
            $table->dropColumn('inventory_import_detail_id');

            $table->unsignedBigInteger('accounting_stock_id')->nullable();
            $table->foreign('accounting_stock_id')->references('id')->on('accounting_stocks');

            $table->bigInteger('objectable_id');
            $table->bigInteger('objectable_type');
        });

        Schema::table('stocks', function (Blueprint $table) {
            $table->dropColumn('prepick_qty');
            $table->dropColumn('accounting_qty');
        });

        Schema::table('stock_position_details', function (Blueprint $table) {
            $table->unsignedBigInteger('company_id')->nullable();
            $table->foreign('company_id')->references('id')->on('companies');
        });

        Schema::table('stock_logs', function (Blueprint $table) {
            $table->dropForeign(['warehouse_export_lot_id']);
            $table->dropForeign(['warehouse_import_lot_id']);
            $table->dropForeign(['beginning_stock_id']);
            $table->dropForeign(['warehouse_reimport_lot_id']);
            $table->dropForeign(['inventory_export_detail_id']);
            $table->dropForeign(['inventory_import_detail_id']);
            $table->dropForeign(['warehouse_reexport_lot_id']);

            $table->dropColumn(['warehouse_export_lot_id']);
            $table->dropColumn(['warehouse_import_lot_id']);
            $table->dropColumn(['beginning_stock_id']);
            $table->dropColumn(['warehouse_reimport_lot_id']);
            $table->dropColumn(['inventory_export_detail_id']);
            $table->dropColumn(['inventory_import_detail_id']);
            $table->dropColumn(['warehouse_reexport_lot_id']);
            $table->bigInteger('objectable_id');
            $table->string('objectable_type');
        });

        Schema::table('stock_position_logs', function (Blueprint $table) {
            $table->dropForeign(['warehouse_export_lot_detail_id']);
            $table->dropForeign(['warehouse_import_lot_detail_id']);
            $table->dropForeign(['position_transfer_detail_id']);
            $table->dropForeign(['beginning_stock_id']);
            $table->dropForeign(['warehouse_reimport_lot_detail_id']);
            $table->dropForeign(['inventory_import_detail_id']);
            $table->dropForeign(['inventory_export_detail_id']);
            $table->dropForeign(['warehouse_reexport_lot_detail_id']);

            $table->dropColumn(['warehouse_export_lot_detail_id']);
            $table->dropColumn(['warehouse_import_lot_detail_id']);
            $table->dropColumn(['position_transfer_detail_id']);
            $table->dropColumn(['beginning_stock_id']);
            $table->dropColumn(['warehouse_reimport_lot_detail_id']);
            $table->dropColumn(['inventory_import_detail_id']);
            $table->dropColumn(['inventory_export_detail_id']);
            $table->dropColumn(['warehouse_reexport_lot_detail_id']);
            $table->bigInteger('objectable_id');
            $table->string('objectable_type');
        });

        Schema::table('product_import_requests', function (Blueprint $table) {
            $table->dropForeign(['warehouse_id']);
            $table->dropColumn(['warehouse_id']);
        });


    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('accounting_warehouses');
        Schema::dropIfExists('accounting_stocks');

    }
}
