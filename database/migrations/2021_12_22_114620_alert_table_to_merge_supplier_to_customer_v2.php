<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlertTableToMergeSupplierToCustomerV2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inland_order_request_products', function (Blueprint $table) {
            $table->dropForeign(['supplier_id']);
        });

        Schema::table('inland_buy_contracts', function (Blueprint $table) {
            $table->dropForeign(['supplier_id']);
        });

        Schema::table('product_arrived_notifies', function (Blueprint $table) {
            $table->dropForeign(['supplier_id']);
        });

        Schema::table('product_import_requests', function (Blueprint $table) {
            $table->dropForeign(['supplier_id']);
        });

        Schema::table('warehouse_import_requests', function (Blueprint $table) {
            $table->dropForeign(['supplier_id']);
        });

        Schema::table('warehouse_imports', function (Blueprint $table) {
            $table->dropForeign(['supplier_id']);
        });

        Schema::table('vehicles', function (Blueprint $table) {
            $table->dropForeign(['owner']);
        });

        Schema::table('delivery_cost_summary_quotations', function (Blueprint $table) {
            $table->dropForeign('dcsq_s');
        });

        Schema::table('other_delivery_payment_request_details', function (Blueprint $table) {
            $table->dropForeign('odprd_s');
        });

        $tables_name = [
            'buy_contracts',
            'buy_contract2',
            'buy_requests',
            'inland_buy_contract2',
            'inland_product_arrived_notifies',
            'product_arrived_notify2',
            'rule_inland_buy_contracts',
            'rule_inland_product_arrived_notifies',
            'external_equipments',
            'order_summary2',
            'order_import_requests',
            'delivery_contracts',
            'delivery_payment_requests',
            'import_costs',
            'model_costs',
            'other_delivery_payment_requests',
            'project_analysis_costs',
            'project_quotation_costs'
        ];

        foreach ($tables_name as $table_name) {
            Schema::table($table_name, function (Blueprint $table) {
                $table->dropForeign(['supplier_id']);
            });
        }

        $tables_name = [
            'activity_has_delivery_trips',
            'delivery_payment_request_details',
            'delivery_trips',
            'other_delivery_trips'
        ];
        foreach ($tables_name as $table_name) {
            Schema::table($table_name, function (Blueprint $table) {
                $table->dropForeign(['vehicle_owner_id']);
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {

    }
}
