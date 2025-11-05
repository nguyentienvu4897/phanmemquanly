<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableWrSettlementContractDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('wr_settlement_contract_details', function (Blueprint $table) {
            $table->unsignedBigInteger('settlement_contract_id')->nullable()->change();
            $table->unsignedBigInteger('settlement_tab_id')->nullable()->after('settlement_contract_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('wr_settlement_contract_details', function (Blueprint $table) {
            $table->dropColumn('settlement_tab_id');
        });
    }
}
