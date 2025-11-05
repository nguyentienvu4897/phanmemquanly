<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlertFieldFirmQuotationTabIdOfFirmContractTabsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('firm_contract_tabs', function (Blueprint $table) {
            $table->unsignedBigInteger('firm_quotation_tab_id')->nullable()->change();
            $table->decimal('vat_percent', 5)->default(0)->nullable()->change();
        });

        Schema::table('firm_contract_tab_products', function (Blueprint $table) {
            $table->unsignedBigInteger('firm_quotation_tab_product_id')->nullable()->change();
        });

        Schema::table('firm_contract_groups', function (Blueprint $table) {
            $table->unsignedBigInteger('firm_quotation_group_id')->nullable()->change();
            $table->decimal('vat_percent', 5)->default(0)->nullable()->change();
        });

        Schema::table('firm_contract_group_products', function (Blueprint $table) {
            $table->unsignedBigInteger('firm_quotation_group_product_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
