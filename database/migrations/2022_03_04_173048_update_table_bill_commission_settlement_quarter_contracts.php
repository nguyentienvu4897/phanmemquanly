<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillCommissionSettlementQuarterContracts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_commission_settlement_quarter_contracts', function (Blueprint $table) {
            $table->bigInteger('bill_commission_settlement_quarter_employee_create_contract_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bill_commission_settlement_quarter_contracts', function (Blueprint $table) {
            $table->dropColumn('bill_commission_settlement_quarter_employee_create_contract_id');
        });
    }
}
