<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRuleInlandBuyContractIdToInlandOrderSummary2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inland_order_summary2', function (Blueprint $table) {
            $table->unsignedBigInteger('rule_inland_buy_contract_id')->nullable();
            $table->foreign('rule_inland_buy_contract_id', 'ios_ribc')->references('id')->on('rule_inland_buy_contracts');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inland_order_summary2', function (Blueprint $table) {
            $table->dropForeign('ios_ribc');
            $table->dropColumn('rule_inland_buy_contract_id');
        });
    }
}
