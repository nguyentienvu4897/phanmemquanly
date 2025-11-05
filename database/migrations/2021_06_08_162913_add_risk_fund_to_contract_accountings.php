<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRiskFundToContractAccountings extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('contract_accountings', function (Blueprint $table) {
			$table->decimal('diff_department_lead_percent', 5, 2)->default(0);
			$table->decimal('diff_part_lead_percent', 5, 2)->default(0);
			$table->decimal('diff_employee_percent', 5, 2)->default(0);
			$table->decimal('diff_department_lead_amount', 16, 2)->default(0);
			$table->decimal('diff_part_lead_amount', 16, 2)->default(0);
			$table->decimal('diff_employee_amount', 16, 2)->default(0);

			$table->decimal('commission_department_lead_percent', 5, 2)->default(0);
			$table->decimal('commission_part_lead_percent', 5, 2)->default(0);
			$table->decimal('commission_employee_percent', 5, 2)->default(0);
			$table->decimal('commission_department_lead_amount', 16, 2)->default(0);
			$table->decimal('commission_part_lead_amount', 16, 2)->default(0);
			$table->decimal('commission_employee_amount', 16, 2)->default(0);

            $table->decimal('risk_fund', 5, 2)->default(0);
			$table->decimal('risk_fund_amount', 16, 2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('contract_accountings', function (Blueprint $table) {
            $table->dropColumn('risk_fund');
			$table->dropColumn('risk_fund_amount');
        });
    }
}
