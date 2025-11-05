<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateSettlementContractDepartmentsV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('settlement_contract_departments', function (Blueprint $table) {
            $table->unsignedBigInteger('wr_settlement_contract_detail_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('settlement_contract_departments', function (Blueprint $table) {
            $table->dropColumn('wr_settlement_contract_detail_id');
        });
    }
}
