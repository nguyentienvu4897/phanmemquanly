<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldFirmContractTabIdToTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_export_requests', function (Blueprint $table) {
            $table->renameColumn('firm_tab_id', 'firm_contract_tab_id');
        });
        Schema::table('borrow_sell_requests', function (Blueprint $table) {
            $table->renameColumn('firm_tab_id', 'firm_contract_tab_id');
        });

        Schema::table('borrow_sells', function (Blueprint $table) {
            $table->renameColumn('firm_tab_id', 'firm_contract_tab_id');
        });

        Schema::table('warehouse_export_requests', function (Blueprint $table) {
            $table->unsignedBigInteger('firm_contract_tab_id')->nullable();
        });

        Schema::table('warehouse_exports', function (Blueprint $table) {
            $table->unsignedBigInteger('firm_contract_tab_id')->nullable();
        });

        Schema::table('product_exports', function (Blueprint $table) {
            $table->unsignedBigInteger('firm_contract_tab_id')->nullable();
        });

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_export_requests', function (Blueprint $table) {
            $table->renameColumn('firm_contract_tab_id', 'firm_tab_id');
        });
        Schema::table('borrow_sell_requests', function (Blueprint $table) {
            $table->renameColumn('firm_contract_tab_id', 'firm_tab_id');
        });

        Schema::table('borrow_sells', function (Blueprint $table) {
            $table->renameColumn('firm_contract_tab_id', 'firm_tab_id');
        });

        Schema::table('warehouse_export_requests', function (Blueprint $table) {
            $table->dropColumn('firm_contract_tab_id');
        });

        Schema::table('warehouse_exports', function (Blueprint $table) {
            $table->dropColumn('firm_contract_tab_id');
        });

        Schema::table('product_exports', function (Blueprint $table) {
            $table->dropColumn('firm_contract_tab_id');
        });

        Schema::table('borrow_sell_requests', function (Blueprint $table) {
            $table->dropColumn('firm_contract_tab_id');
        });

    }
}
