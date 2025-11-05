<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableWrServiceContractV2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('wr_service_contract_products', function (Blueprint $table) {
            $table->float('contract_qty', 16, 2)->after('engineering_work_qty')->default(0)->comment('SL còn lại trên HD PLG');
            $table->float('annex_qty', 16, 2)->after('contract_qty')->default(0)->comment('SL giảm PLG');
        });
        Schema::table('wr_service_contract_product_services', function (Blueprint $table) {
            $table->float('contract_qty', 16, 2)->after('quantity')->default(0)->comment('SL còn lại trên HD PLG');
            $table->float('annex_qty', 16, 2)->after('contract_qty')->default(0)->comment('SL giảm PLG');
        });
        Schema::table('wr_service_contract_product_items', function (Blueprint $table) {
            $table->float('contract_qty', 16, 2)->after('quantity')->default(0)->comment('SL còn lại trên HD PLG');
            $table->float('annex_qty', 16, 2)->after('contract_qty')->default(0)->comment('SL giảm PLG');
        });
        Schema::table('wr_service_contract_merchandises', function (Blueprint $table) {
            $table->float('contract_qty', 16, 2)->after('qty')->default(0)->comment('SL còn lại trên HD PLG');
            $table->float('annex_qty', 16, 2)->after('contract_qty')->default(0)->comment('SL giảm PLG');
        });
        Schema::table('wr_service_contract_extend_product_services', function (Blueprint $table) {
            $table->float('contract_qty', 16, 2)->after('quantity')->default(0)->comment('SL còn lại trên HD PLG');
            $table->float('annex_qty', 16, 2)->after('contract_qty')->default(0)->comment('SL giảm PLG');
        });
        Schema::table('wr_service_contract_extend_product_service_items', function (Blueprint $table) {
            $table->float('contract_qty', 16, 2)->after('qty')->default(0)->comment('SL còn lại trên HD PLG');
            $table->float('annex_qty', 16, 2)->after('contract_qty')->default(0)->comment('SL giảm PLG');
        });
        Schema::table('wr_service_contract_items', function (Blueprint $table) {
            $table->float('annex_qty');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('wr_service_contract_products', function (Blueprint $table) {
            $table->dropColumn('contract_qty');
            $table->dropColumn('annex_qty');
        });
        Schema::table('wr_service_contract_product_services', function (Blueprint $table) {
            $table->dropColumn('contract_qty');
            $table->dropColumn('annex_qty');
        });
        Schema::table('wr_service_contract_product_items', function (Blueprint $table) {
            $table->dropColumn('contract_qty');
            $table->dropColumn('annex_qty');
        });
        Schema::table('wr_service_contract_merchandises', function (Blueprint $table) {
            $table->dropColumn('contract_qty');
            $table->dropColumn('annex_qty');
        });
        Schema::table('wr_service_contract_extend_product_services', function (Blueprint $table) {
            $table->dropColumn('contract_qty');
            $table->dropColumn('annex_qty');
        });
        Schema::table('wr_service_contract_extend_product_service_items', function (Blueprint $table) {
            $table->dropColumn('contract_qty');
            $table->dropColumn('annex_qty');
        });
        Schema::table('wr_service_contract_items', function (Blueprint $table) {
            $table->dropColumn('annex_qty');
        });
    }
}
