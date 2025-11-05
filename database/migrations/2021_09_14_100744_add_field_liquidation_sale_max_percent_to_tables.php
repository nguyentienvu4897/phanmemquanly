<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldLiquidationSaleMaxPercentToTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('root_contract_products', function (Blueprint $table) {
            $table->decimal('liquidation_sale_max_percent', 5, 2)->default(0)->after('sale_max_percent');
        });
        Schema::table('contract_products', function (Blueprint $table) {
            $table->decimal('liquidation_sale_max_percent', 5, 2)->default(0)->after('sale_max_percent');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('root_contract_products', function (Blueprint $table) {
            $table->dropColumn('liquidation_sale_max_percent');
        });
        Schema::table('contract_products', function (Blueprint $table) {
            $table->dropColumn('liquidation_sale_max_percent');
        });
    }
}
