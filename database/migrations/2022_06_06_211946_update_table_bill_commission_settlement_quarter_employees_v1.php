<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillCommissionSettlementQuarterEmployeesV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_commission_settlement_quarter_employees', function (Blueprint $table) {
            $table->decimal('sum_actual_sale', 16, 2)->change();
            $table->decimal('sum_diff_employee_amount', 16, 2)->change();
            $table->decimal('sum_commission_month_contract', 16, 2)->change();
            $table->decimal('sum_commission_month_employee', 16, 2)->change();
            $table->decimal('sum_commission_quarter_contract', 16, 2)->change();
            $table->decimal('sum_commission_quarter_employee', 16, 2)->change();
            $table->decimal('sum_commission_contract', 16, 2)->change();
            $table->decimal('sum_commission_employee', 16, 2)->change();
            $table->decimal('sum_commission_bonus_contract', 16, 2)->change();
            $table->decimal('sum_commission_bonus_employee', 16, 2)->change();
            $table->decimal('sum_income_quarter', 16, 2)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bill_commission_settlement_quarter_employees', function (Blueprint $table) {
            //
        });
    }
}
