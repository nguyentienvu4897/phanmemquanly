<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldProjectContractTabProductIdToTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_export_request_details', function (Blueprint $table) {
            $table->dropForeign('perd_pcgp');
            $table->dropColumn('project_contract_group_product_id');
        });

        Schema::table('warehouse_export_request_details', function (Blueprint $table) {
            $table->dropForeign('werd_pcgp');
            $table->dropColumn('project_contract_group_product_id');
        });

        Schema::table('warehouse_export_lots', function (Blueprint $table) {
            $table->dropForeign('wel_pcgp');
            $table->dropColumn('project_contract_group_product_id');
        });

        Schema::table('tmp_warehouse_export_lots', function (Blueprint $table) {
            $table->dropForeign('twel_pcgp');
            $table->dropColumn('project_contract_group_product_id');
        });

        Schema::table('product_export_details', function (Blueprint $table) {
            $table->dropForeign('ped_pcgp');
            $table->dropColumn('project_contract_group_product_id');
        });

        Schema::table('product_export_request_details', function (Blueprint $table) {
            $table->unsignedBigInteger('project_contract_tab_product_id')->nullable();
        });

        Schema::table('warehouse_export_request_details', function (Blueprint $table) {
            $table->unsignedBigInteger('project_contract_tab_product_id')->nullable();
        });

        Schema::table('warehouse_export_lots', function (Blueprint $table) {
            $table->unsignedBigInteger('project_contract_tab_product_id')->nullable();
        });

        Schema::table('tmp_warehouse_export_lots', function (Blueprint $table) {
            $table->unsignedBigInteger('project_contract_tab_product_id')->nullable();
        });

        Schema::table('product_export_details', function (Blueprint $table) {
            $table->unsignedBigInteger('project_contract_tab_product_id')->nullable();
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
            $table->unsignedBigInteger('project_contract_group_product_id')->nullable();
            $table->foreign('project_contract_group_product_id', 'perd_pcgp')->references('id')->on('project_contract_group_products');
        });

        Schema::table('warehouse_export_request_details', function (Blueprint $table) {
            $table->unsignedBigInteger('project_contract_group_product_id')->nullable();
            $table->foreign('project_contract_group_product_id', 'werd_pcgp')->references('id')->on('project_contract_group_products');
        });

        Schema::table('warehouse_export_lots', function (Blueprint $table) {
            $table->unsignedBigInteger('project_contract_group_product_id')->nullable();
            $table->foreign('project_contract_group_product_id', 'wel_pcgp')->references('id')->on('project_contract_group_products');
        });

        Schema::table('tmp_warehouse_export_lots', function (Blueprint $table) {
            $table->unsignedBigInteger('project_contract_group_product_id')->nullable();
            $table->foreign('project_contract_group_product_id', 'twel_pcgp')->references('id')->on('project_contract_group_products');
        });

        Schema::table('product_export_details', function (Blueprint $table) {
            $table->unsignedBigInteger('project_contract_group_product_id')->nullable();
            $table->foreign('project_contract_group_product_id', 'ped_pcgp')->references('id')->on('project_contract_group_products');
        });

        Schema::table('product_export_request_details', function (Blueprint $table) {
            $table->dropColumn('project_contract_tab_product_id');
        });

        Schema::table('warehouse_export_request_details', function (Blueprint $table) {
            $table->dropColumn('project_contract_tab_product_id');
        });

        Schema::table('warehouse_export_lots', function (Blueprint $table) {
            $table->dropColumn('project_contract_tab_product_id');
        });

        Schema::table('tmp_warehouse_export_lots', function (Blueprint $table) {
            $table->dropColumn('project_contract_tab_product_id');
        });

        Schema::table('product_export_details', function (Blueprint $table) {
            $table->dropColumn('project_contract_tab_product_id');
        });
    }
}
