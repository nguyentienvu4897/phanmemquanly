<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateBillCommissionSettlementMonthEmployeeContracts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_commission_settlement_month_employee_contracts', function (Blueprint $table) {
            $table->tinyInteger('contract_type')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bill_commission_settlement_month_employee_contracts', function (Blueprint $table) {
            $table->dropColumn('contract_type');
        });
    }
}
