<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableProductPrepickRequestV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_prepick_requests', function (Blueprint $table) {
            $table->bigInteger('contractable_id')->nullable();
            $table->bigInteger('contractable_type')->nullable();
            if (Schema::hasColumn('product_prepick_requests', 'warehouse_id')) {
                $table->dropForeign(['warehouse_id']);
                $table->dropColumn(['warehouse_id']);
            }
            if (Schema::hasColumn('product_prepick_requests', 'contract_id')) {
                $table->dropForeign(['contract_id']);
                $table->dropColumn(['contract_id']);
            }
            if (Schema::hasColumn('product_prepick_requests', 'service_contract_id')) {
                $table->dropForeign(['service_contract_id']);
                $table->dropColumn('service_contract_id');
            }
            if (Schema::hasColumn('product_prepick_requests', 'project_contract_id')) {
                $table->dropForeign(['project_contract_id']);
                $table->dropColumn('project_contract_id');
            }

            if (Schema::hasColumn('product_prepick_requests', 'firm_contract_id')) {
                $table->dropColumn('firm_contract_id');
            }

        });

        if (Schema::hasTable('prepick_stock_details')) {
            Schema::rename('prepick_stock_details', 'prepick_details');
        }

        Schema::table('prepick_details', function (Blueprint $table) {
            if (Schema::hasColumn('prepick_details', 'stock_id')) {
                $table->dropForeign('prepick_stock_details_stock_id_foreign');
                $table->dropColumn('stock_id');
            }
        });

        Schema::table('prepick_logs', function (Blueprint $table) {
            if (Schema::hasColumn('prepick_logs', 'prepick_stock_detail_id')) {
                $table->dropForeign(['prepick_stock_detail_id']);
                $table->renameColumn('prepick_stock_detail_id', 'prepick_detail_id');
            }

            if (Schema::hasColumn('prepick_logs', 'product_allocation_detail_id')) {
                $table->dropForeign(['product_allocation_detail_id']);
                $table->dropColumn(['product_allocation_detail_id']);
            }

            if (Schema::hasColumn('prepick_logs', 'inland_product_allocation_detail_id')) {
                $table->dropForeign(['inland_product_allocation_detail_id']);
                $table->dropColumn(['inland_product_allocation_detail_id']);
            }

            if (Schema::hasColumn('prepick_logs', 'product_export_detail_id')) {
                $table->dropForeign(['product_export_detail_id']);
                $table->dropColumn(['product_export_detail_id']);
            }

            if (Schema::hasColumn('prepick_logs', 'prepick_transfer_id')) {
                $table->dropForeign(['prepick_transfer_id']);
                $table->dropColumn('prepick_transfer_id');
            }

            if (Schema::hasColumn('prepick_logs', 'prepick_cancel_detail_id')) {
                $table->dropForeign(['prepick_cancel_detail_id']);
                $table->dropColumn('prepick_cancel_detail_id');
            }

            if (Schema::hasColumn('prepick_logs', 'transfer_product_allocation_detail_id')) {
                $table->dropForeign('tpad_pl');
                $table->dropColumn(['transfer_product_allocation_detail_id']);
            }

            if (Schema::hasColumn('prepick_logs', 'prepick_extend_request_detail_id')) {
                $table->dropForeign(['prepick_extend_request_detail_id']);
                $table->dropColumn(['prepick_extend_request_detail_id']);
            }

            if (Schema::hasColumn('prepick_logs', 'product_import_detail_id')) {
                $table->dropForeign(['product_import_detail_id']);
                $table->dropColumn(['product_import_detail_id']);
            }

            if (Schema::hasColumn('prepick_logs', 'prepick_transfer2_detail_id')) {
                $table->dropForeign(['prepick_transfer2_detail_id']);
                $table->dropColumn(['prepick_transfer2_detail_id']);
            }

            if (Schema::hasColumn('prepick_logs', 'product_import_detail_customer_id')) {
                $table->dropColumn(['product_import_detail_customer_id']);
            }

            $table->bigInteger('objectable_id')->nullable();
            $table->string('objectable_type')->nullable();
        });

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_prepick_requests', function (Blueprint $table) {
            $table->dropColumn('contractable_id');
            $table->dropColumn('contractable_type');
        });

        Schema::table('prepick_logs', function (Blueprint $table) {
            $table->dropColumn('objectable_id');
            $table->dropColumn('objectable_type');
        });

    }
}
