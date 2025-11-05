<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldPartIdToTables extends Migration
{
    const TABLES = [
        'other_delivery_trips',
        'order_request2',
        'product_arrived_notifies',
        'quotations',
        'service_quotations',
        'delivery_trips',
        'employee_delivery_payments',
        'inventories',
        'inventory_imports',
        'join_export_requests',
        'position_inventories',
        'position_transfers',
        'product_imports',
        'product_exports',
        'product_export_requests',
        'product_import_requests',
        'product_prepick_requests',
        'product_allocations',
        'inland_product_allocations',
        'product_transfers',
        'product_transfer_requests',
        'split_export_requests',
        'warehouse_transfers',
        'warehouse_imports',
        'warehouse_export_requests',
        'warehouse_exports',
        'warehouse_import_requests',
        'warehouse_prepick_requests',
        'warehouse_reexports',
        'warehouse_reimports',
        'warranty_payment_requests',
        'warranty_reports',
        'warranty_requests',
        'warranty_works',
    ];

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        foreach (self::TABLES as $table) {
            var_dump($table);
            try {
                Schema::table($table, function (Blueprint $table) {
                    $table->unsignedBigInteger('part_id')->nullable()->after('department_id');
                    $table->foreign('part_id')->references('id')->on('parts');
                });
            } catch (Exception $exception) {
                var_dump($exception->getMessage());
            }
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {

        foreach (self::TABLES as $table) {
            var_dump($table);
            try {
                Schema::table($table, function (Blueprint $table) {
                    $table->dropForeign(['part_id']);
                    $table->dropColumn('part_id');
                });
            } catch (Exception $exception) {
                var_dump($exception->getMessage());
            }
        }

    }
}
