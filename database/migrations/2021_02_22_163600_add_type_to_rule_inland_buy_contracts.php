<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTypeToRuleInlandBuyContracts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('rule_inland_buy_contracts', function (Blueprint $table) {
            $table->integer('type')->default(1);
            $table->unsignedBigInteger('parent_contract_id')->nullable();
            $table->foreign('parent_contract_id')->references('id')->on('rule_inland_buy_contracts');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('rule_inland_buy_contracts', function (Blueprint $table) {
            $table->dropColumn('type');
            $table->dropForeign(['parent_contract_id']);
            $table->dropColumn('parent_contract_id');
        });
    }
}
