<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateIndexDB extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('firm_quotation_tabs', function (Blueprint $table) {
            $table->index(['firm_quotation_id']);
        });
        Schema::table('firm_quotation_tab_products', function (Blueprint $table) {
            $table->index(['parent_id']);
            $table->index(['firm_quotation_id']);
            $table->index(['product_id']);
            $table->index(['model_id']);
            $table->index(['brand_id']);
            $table->index(['origin_id']);
            $table->index(['unit_id']);
        });
        Schema::table('firm_quotation_groups', function (Blueprint $table) {
            $table->index(['firm_quotation_id']);
        });
        Schema::table('firm_quotation_group_products', function (Blueprint $table) {
            $table->index(['parent_id']);
            $table->index(['firm_quotation_id']);
            $table->index(['product_id']);
            $table->index(['model_id']);
            $table->index(['brand_id']);
            $table->index(['origin_id']);
            $table->index(['unit_id']);
        });
        Schema::table('firm_contract_tabs', function (Blueprint $table) {
            $table->index(['firm_contract_id']);
            $table->index(['root_firm_contract_id']);
            $table->index(['firm_quotation_tab_id']);
        });
        Schema::table('firm_contract_tab_products', function (Blueprint $table) {
            $table->index(['parent_id']);
            $table->index(['root_firm_contract_id']);
            $table->index(['root_firm_contract_tab_id']);
            $table->index(['firm_quotation_tab_product_id']);
            $table->index(['product_id']);
            $table->index(['model_id']);
            $table->index(['brand_id']);
            $table->index(['origin_id']);
            $table->index(['unit_id']);
        });
        Schema::table('firm_contract_groups', function (Blueprint $table) {
            $table->index(['firm_contract_id']);
            $table->index(['firm_quotation_group_id']);
        });
        Schema::table('firm_contract_group_products', function (Blueprint $table) {
            $table->index(['parent_id']);
            $table->index(['firm_contract_id']);
            $table->index(['firm_quotation_group_product_id'], 'idx_fqgpi');
            $table->index(['product_id']);
            $table->index(['model_id']);
            $table->index(['brand_id']);
            $table->index(['origin_id']);
            $table->index(['unit_id']);
        });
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
