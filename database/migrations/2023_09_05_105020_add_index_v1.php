<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIndexV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('account_details', function (Blueprint $table) {
            $table->index(['contractable_id', 'contractable_type'], 'idx_contractable');
        });


        Schema::table('wr_service_contracts', function (Blueprint $table) {
            $table->index(['parent_id']);
            $table->index(['type']);
                $table->index(['created_at']);

                $table->bigInteger('part_id')->after('department_id');
                $table->index(['company_id']);
                $table->index(['department_id']);
                $table->index(['part_id']);
                $table->index(['created_by']);
                $table->index(['customer_id']);
        });

        Schema::table('firm_contracts', function (Blueprint $table) {
            $table->index(['parent_contract_id']);
            $table->index(['type']);
            $table->index(['created_at']);

            $table->index(['company_id']);
            $table->index(['department_id']);
            $table->index(['part_id']);
            $table->index(['created_by']);
            $table->index(['customer_id']);
        });

        Schema::table('firm_contract_costs', function (Blueprint $table) {
            $table->index(['firm_contract_id']);
        });

        Schema::table('firm_contract_tab_products', function (Blueprint $table) {
            $table->index(['firm_contract_id']);
        });

        Schema::table('firm_support_accounting', function (Blueprint $table) {
            $table->index(['contractable_id']);
        });

        Schema::table('product_exports', function (Blueprint $table) {
            $table->index(['type']);
            $table->index(['firm_contract_id']);
            $table->index(['wr_service_contract_id']);
        });

        Schema::table('product_export_details', function (Blueprint $table) {
            $table->index(['wr_service_contract_item_id']);
        });

        Schema::table('product_export_request_details', function (Blueprint $table) {
            $table->index(['wr_service_contract_item_id']);
        });

        Schema::table('borrow_sell_products', function (Blueprint $table) {
            $table->index(['objectable_id']);
            $table->index(['objectable_type']);
            $table->index(['objectable_id', 'objectable_type'], 'idx_objectable');
        });

        Schema::table('borrow_sell_product_details', function (Blueprint $table) {
            $table->index(['product_export_request_detail_id'], 'idx_perd_id');
        });

        Schema::table('product_imports', function (Blueprint $table) {
            $table->index(['type']);
            $table->index(['firm_contract_id']);
            $table->index(['wr_service_contract_id']);
            $table->index(['product_import_request_id']);
        });

        Schema::table('wr_support_accounting', function (Blueprint $table) {
            $table->index(['contractable_id']);
        });

        Schema::table('wr_service_contract_products', function (Blueprint $table) {
            $table->index(['device_error_id']);
            $table->index(['wr_service_contract_id']);
        });

        Schema::table('wr_service_contract_product_services', function (Blueprint $table) {
            $table->index(['wr_service_contract_id'], 'idx_wrsc_id');
        });

        Schema::table('wr_service_contract_items', function (Blueprint $table) {
            $table->index(['wr_service_contract_id'], 'idx_wrsc_id');
        });

        Schema::table('wr_service_contract_extend_product_services', function (Blueprint $table) {
            $table->index(['wr_service_contract_id'], 'idx_wrsc_id');
        });

        Schema::table('wr_service_contract_costs', function (Blueprint $table) {
            $table->index(['wr_service_contract_id'], 'idx_wrsc_id');
        });

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('account_details', function (Blueprint $table) {
            //
        });
    }
}
