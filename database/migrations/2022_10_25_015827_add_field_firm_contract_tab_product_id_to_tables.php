<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldFirmContractTabProductIdToTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_export_request_details', function (Blueprint $table) {
            $table->unsignedBigInteger('firm_contract_tab_product_id')->nullable();
        });

        Schema::table('warehouse_export_request_details', function (Blueprint $table) {
            $table->unsignedBigInteger('firm_contract_tab_product_id')->nullable();
        });

        Schema::table('warehouse_export_lots', function (Blueprint $table) {
            $table->unsignedBigInteger('firm_contract_tab_product_id')->nullable();
        });

        Schema::table('tmp_warehouse_export_lots', function (Blueprint $table) {
            $table->unsignedBigInteger('firm_contract_tab_product_id')->nullable();
        });

        Schema::table('product_export_details', function (Blueprint $table) {
            $table->unsignedBigInteger('firm_contract_tab_product_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_export_request_details', function (Blueprint $table) {
            $table->dropColumn('firm_contract_tab_product_id');
        });

        Schema::table('warehouse_export_request_details', function (Blueprint $table) {
            $table->dropColumn('firm_contract_tab_product_id');
        });

        Schema::table('warehouse_export_lots', function (Blueprint $table) {
            $table->dropColumn('firm_contract_tab_product_id');
        });

        Schema::table('tmp_warehouse_export_lots', function (Blueprint $table) {
            $table->dropColumn('firm_contract_tab_product_id');
        });

        Schema::table('product_export_details', function (Blueprint $table) {
            $table->dropColumn('firm_contract_tab_product_id');
        });
    }
}
