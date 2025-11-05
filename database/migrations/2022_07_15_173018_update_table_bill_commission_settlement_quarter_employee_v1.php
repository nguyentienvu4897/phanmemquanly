<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillCommissionSettlementQuarterEmployeeV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_commission_settlement_quarter_employees', function (Blueprint $table) {
            $table->bigInteger('employee_company_id')->nullable();
            $table->bigInteger('employee_department_id')->nullable();
            $table->bigInteger('employee_part_id')->nullable();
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
            $table->dropColumn('employee_company_id');
            $table->dropColumn('employee_department_id');
            $table->dropColumn('employee_part_id');
        });
    }
}
