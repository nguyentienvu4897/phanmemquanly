<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateContractAccountings extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('contract_accountings', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('contract_id');
            $table->foreign('contract_id')->references('id')->on('contracts');

            $table->decimal('total_price', 16, 2);
            $table->decimal('sale_quota', 16, 2);
            $table->decimal('net_price', 16, 2);
            $table->decimal('sale_invoice', 16, 2)->default(0);
            $table->decimal('commission_cost', 16, 2)->default(0);
            $table->decimal('market_development_percent', 16, 2)->default(0);
            $table->decimal('market_development_cost', 16, 2)->default(0);
            $table->decimal('sale_fund_remain', 16, 2);
            $table->decimal('difference_tax_percent', 5, 2)->default(0);
            $table->decimal('difference_tax_amount', 16, 2)->default(0);
            $table->decimal('cost_after_sale', 16, 2);
            $table->decimal('total_extra_cost', 16, 2)->default(0);
            $table->decimal('vat_extra_cost_percent', 5, 2)->default(0);
            $table->decimal('vat_extra_cost', 16, 2)->default(0);
            $table->decimal('delivery_cost', 16, 2)->default(0);
            $table->decimal('cost_before_vat', 16, 2);
            $table->decimal('vat_cost_percent', 5, 2)->default(0);
            $table->decimal('vat_cost', 16, 2);
            $table->decimal('payed_cost', 16, 2);
            $table->decimal('customer_cost', 16, 2)->default(0);
            $table->decimal('employee_get', 16, 2);
            $table->decimal('company_cost_price', 16, 2);
            $table->decimal('gain_from_contract', 16, 2);
            $table->decimal('risk_fund', 5, 2);
            $table->decimal('risk_fund_amount', 16, 2);

            $table->decimal('month_department_percent', 5, 2);
            $table->decimal('month_department_amount', 16, 2);
            $table->decimal('month_department_lead_percent', 5, 2);
            $table->decimal('month_department_lead_amount', 16, 2);
            $table->decimal('month_part_lead_percent', 5, 2);
            $table->decimal('month_part_lead_amount', 16, 2);
            $table->decimal('month_employee_percent', 5, 2);
            $table->decimal('month_employee_amount', 16, 2);

            $table->decimal('temp_profit', 16, 2);
            $table->decimal('contract_effect', 5, 2);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('contract_accountings');
    }
}
