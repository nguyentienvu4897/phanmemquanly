<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableWrServiceContractV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('wr_service_contracts', function (Blueprint $table) {
            $table->bigInteger('signer_id')->nullable();
            $table->bigInteger('signer_role_id')->nullable();
            $table->dropColumn('warranty_discount');
            $table->dropColumn('repair_maintain_discount');
            $table->float('work_repair_discount', 16, 2)->default(0);
            $table->float('service_repair_discount', 16, 2)->default(0);
            $table->float('item_repair_discount', 16, 2)->default(0);
            $table->float('work_maintain_discount', 16, 2)->default(0);
            $table->float('item_maintain_discount', 16, 2)->default(0);
        });
        Schema::table('wr_service_contract_costs', function (Blueprint $table) {
            $table->float('repair_price_extra', 16, 2)->default(0);
            $table->float('discount_value_repair', 16, 2)->default(0);
            $table->float('repair_price_before_vat', 16, 2)->default(0);

        });
        Schema::table('wr_service_contract_products', function (Blueprint $table) {
            $table->float('sale_max_percent')->default(0);
        });
        Schema::table('wr_service_contract_product_items', function (Blueprint $table) {
            $table->float('sale_max_percent')->default(0);
        });
        Schema::table('wr_service_contract_product_services', function (Blueprint $table) {
            $table->float('sale_max_percent')->default(0);
        });
        Schema::table('wr_service_contract_extend_products', function (Blueprint $table) {
            $table->float('sale_max_percent')->default(0);
        });
        Schema::table('wr_service_contract_extend_product_services', function (Blueprint $table) {
            $table->float('sale_max_percent')->default(0);
        });
        Schema::table('wr_service_contract_extend_product_service_items', function (Blueprint $table) {
            $table->float('sale_max_percent')->default(0);
        });
        Schema::table('wr_service_contract_merchandises', function (Blueprint $table) {
            $table->float('sale_max_percent')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('wr_service_contracts', function (Blueprint $table) {
            $table->dropColumn('signer_id');
            $table->dropColumn('signer_role_id');
            $table->float('warranty_discount');
            $table->float('repair_maintain_discount');
            $table->dropColumn('work_repair_discount');
            $table->dropColumn('service_repair_discount');
            $table->dropColumn('item_repair_discount');
            $table->dropColumn('work_maintain_discount');
            $table->dropColumn('item_maintain_discount');
        });
        Schema::table('wr_service_contract_costs', function (Blueprint $table) {
            $table->dropColumn('repair_price_extra');
            $table->dropColumn('discount_value_repair');
            $table->dropColumn('repair_price_before_vat');

        });
        Schema::table('wr_service_contract_products', function (Blueprint $table) {
            $table->dropColumn('sale_max_percent');
        });
        Schema::table('wr_service_contract_product_items', function (Blueprint $table) {
            $table->dropColumn('sale_max_percent');
        });
        Schema::table('wr_service_contract_product_services', function (Blueprint $table) {
            $table->dropColumn('sale_max_percent');
        });
        Schema::table('wr_service_contract_extend_products', function (Blueprint $table) {
            $table->dropColumn('sale_max_percent');
        });

        Schema::table('wr_service_contract_extend_product_services', function (Blueprint $table) {
            $table->dropColumn('sale_max_percent');
        });
        Schema::table('wr_service_contract_extend_product_service_items', function (Blueprint $table) {
            $table->dropColumn('sale_max_percent');
        });
        Schema::table('wr_service_contract_merchandises', function (Blueprint $table) {
            $table->dropColumn('sale_max_percent');
        });
    }
}
