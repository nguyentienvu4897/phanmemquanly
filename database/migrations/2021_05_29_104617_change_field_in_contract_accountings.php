<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeFieldInContractAccountings extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('contract_accountings', function (Blueprint $table) {
            $table->dropColumn('difference_tax_percent');
			$table->dropColumn('difference_tax_amount');
			$table->dropColumn('risk_fund');
			$table->dropColumn('risk_fund_amount');
			$table->dropColumn('month_department_percent');
			$table->dropColumn('month_department_amount');
			$table->dropColumn('month_department_lead_percent');
			$table->dropColumn('month_department_lead_amount');
			$table->dropColumn('month_part_lead_percent');
			$table->dropColumn('month_part_lead_amount');
			$table->dropColumn('month_employee_percent');
			$table->dropColumn('month_employee_amount');
			$table->dropColumn('temp_profit');
			$table->dropColumn('contract_effect');

			$table->decimal('commission_cost_reduce', 16, 2)->nullable();
			$table->decimal('customer_extra_cost', 16, 2)->nullable();
			$table->decimal('market_development_tax', 16, 2)->nullable();
			$table->decimal('employee_get_before_tndn', 16, 2)->nullable();
			$table->decimal('tndn', 16, 2)->nullable();
			$table->decimal('sale_commission', 16, 2)->nullable();
			$table->decimal('revenue_calculate_percent', 5, 2)->nullable();
			$table->decimal('revenue_calculate', 16, 2)->nullable();
			$table->decimal('commission_get_percent', 5, 2)->nullable();
			$table->decimal('commission_get', 16, 2)->nullable();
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
			$table->decimal('difference_tax_percent', 16, 2)->nullable();
			$table->decimal('difference_tax_amount', 16, 2)->nullable();
			$table->decimal('risk_fund', 16, 2)->nullable();
			$table->decimal('risk_fund_amount', 16, 2)->nullable();
			$table->decimal('month_department_percent', 16, 2)->nullable();
			$table->decimal('month_department_amount', 16, 2)->nullable();
			$table->decimal('month_department_lead_percent', 16, 2)->nullable();
			$table->decimal('month_department_lead_amount', 16, 2)->nullable();
			$table->decimal('month_part_lead_percent', 16, 2)->nullable();
			$table->decimal('month_part_lead_amount', 16, 2)->nullable();
			$table->decimal('month_employee_percent', 16, 2)->nullable();
			$table->decimal('month_employee_amount', 16, 2)->nullable();
			$table->decimal('temp_profit', 16, 2)->nullable();
			$table->decimal('contract_effect', 16, 2)->nullable();

			$table->dropColumn('commission_cost_reduce');
			$table->dropColumn('customer_extra_cost');
			$table->dropColumn('market_development_tax');
			$table->dropColumn('employee_get_before_tndn');
			$table->dropColumn('tndn');
			$table->dropColumn('sale_commission');
			$table->dropColumn('revenue_calculate_percent');
			$table->dropColumn('revenue_calculate');
			$table->dropColumn('commission_get_percent');
			$table->dropColumn('commission_get');
        });
    }
}
