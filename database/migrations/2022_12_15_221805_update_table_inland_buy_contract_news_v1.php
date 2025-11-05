<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableInlandBuyContractNewsV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inland_buy_contract_news', function (Blueprint $table) {
            $table->bigInteger('rule_contract_id')->nullable();
            $table->string('rule_contract_code')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inland_buy_contract_news', function (Blueprint $table) {
            $table->dropColumn('rule_contract_id');
            $table->dropColumn('rule_contract_code');
        });
    }
}
