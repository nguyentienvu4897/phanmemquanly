<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIndexToFirmContractsD181223 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('firm_settlement_contract_detail', function (Blueprint $table) {
            $table->index('contractable_id');
        });

        Schema::table('firm_contract_costs', function (Blueprint $table) {
            $table->index('revenue_calculation');
        });

        Schema::table('firm_contracts', function (Blueprint $table) {
            $table->index('approved_time');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('firm_settlement_contract_detail', function (Blueprint $table) {
            $table->dropIndex(['contractable_id']);
        });

        Schema::table('firm_contract_costs', function (Blueprint $table) {
            $table->dropIndex(['revenue_calculation']);
        });

        Schema::table('firm_contracts', function (Blueprint $table) {
            $table->dropIndex(['approved_time']);
        });
    }
}
