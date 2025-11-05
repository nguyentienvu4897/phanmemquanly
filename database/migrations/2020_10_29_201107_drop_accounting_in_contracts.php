<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropAccountingInContracts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('contracts', function (Blueprint $table) {
            $table->dropColumn('net_price');
            $table->dropColumn('department_commission_percent');
            $table->dropColumn('company_gained');
            $table->dropColumn('employee_commission');
            $table->dropColumn('market_development_percent');
            $table->dropColumn('market_development_cost');
            $table->dropColumn('gross_profit');
            $table->dropColumn('progressive_revenue_percent');
            $table->dropColumn('progressive_revenue_amount');
            $table->dropColumn('risk_fund');
            $table->dropColumn('department_commission');
            $table->dropColumn('part_commission_percent');
            $table->dropColumn('part_commission');
            $table->dropColumn('negative_net_price_percent');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('contracts', function (Blueprint $table) {
            $table->decimal('net_price', 16, 2)->nullable();
            $table->decimal('department_commission_percent', 5, 2)->nullable();
            $table->decimal('company_gained', 16, 2)->nullable();
            $table->decimal('employee_commission', 16, 2)->nullable();
            $table->decimal('market_development_percent', 5, 2)->nullable();
            $table->decimal('market_development_cost', 16, 2)->nullable();
            $table->decimal('gross_profit')->nullable();
            $table->decimal('progressive_revenue_percent', 5, 2)->nullable();
            $table->decimal('progressive_revenue_amount', 16, 2)->nullable();
            $table->integer('risk_fund')->nullable();
            $table->decimal('department_commission', 16, 2)->nullable();
            $table->decimal('part_commission_percent', 5, 2)->nullable();
            $table->decimal('part_commission', 16, 2)->nullable();
            $table->decimal('negative_net_price_percent', 5, 2)->nullable();
        });
    }
}
