<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableRuleInlandBuyContractProducs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('rule_inland_buy_contract_products', function (Blueprint $table) {
            $table->float('discount_percent')->default(0);
            $table->float('price_after_discount')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('rule_inland_buy_contract_products', function (Blueprint $table) {
            $table->dropColumn('discount_percent');
            $table->dropColumn('price_after_discount');
        });
    }
}
