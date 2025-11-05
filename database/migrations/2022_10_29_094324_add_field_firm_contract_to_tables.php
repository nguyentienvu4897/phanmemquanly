<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldFirmContractToTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_import_requests', function (Blueprint $table) {
            $table->unsignedBigInteger('firm_contract_id')->nullable();
            $table->unsignedBigInteger('firm_contract_tab_id')->nullable();
        });
        Schema::table('product_imports', function (Blueprint $table) {
            $table->unsignedBigInteger('firm_contract_id')->nullable();
            $table->unsignedBigInteger('firm_contract_tab_id')->nullable();
        });
        Schema::table('warehouse_import_requests', function (Blueprint $table) {
            $table->unsignedBigInteger('firm_contract_id')->nullable();
            $table->unsignedBigInteger('firm_contract_tab_id')->nullable();
        });
        Schema::table('warehouse_imports', function (Blueprint $table) {
            $table->unsignedBigInteger('firm_contract_id')->nullable();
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
        Schema::table('product_import_requests', function (Blueprint $table) {
            $table->dropColumn('firm_contract_id');
            $table->dropColumn('firm_contract_tab_id');
        });
        Schema::table('product_imports', function (Blueprint $table) {
            $table->dropColumn('firm_contract_id');
            $table->dropColumn('firm_contract_tab_id');
        });
        Schema::table('warehouse_import_requests', function (Blueprint $table) {
            $table->dropColumn('firm_contract_id');
            $table->dropColumn('firm_contract_tab_id');
        });
        Schema::table('warehouse_imports', function (Blueprint $table) {
            $table->dropColumn('firm_contract_id');
            $table->dropColumn('firm_contract_tab_id');
        });
    }
}
