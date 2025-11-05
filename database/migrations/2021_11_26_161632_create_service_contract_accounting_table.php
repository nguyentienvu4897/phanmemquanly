<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateServiceContractAccountingTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('service_contract_accounting', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('service_contract_id');
            $table->decimal('price_total', 16)->default(0)->comment("");
            $table->decimal('price_product', 16)->default(0)->comment("");
            $table->decimal('price_service_pack', 16)->default(0)->comment("");
            $table->decimal('price_repair_service', 16)->default(0)->comment("");
            $table->decimal('price_other_cost', 16)->default(0)->comment("");
            $table->decimal('price_delivery_cost', 16)->default(0)->comment("");
            $table->decimal('discount_total', 16)->default(0)->comment("");
            $table->decimal('discount_product', 16)->default(0)->comment("");
            $table->decimal('discount_service_pack', 16)->default(0)->comment("");
            $table->decimal('discount_repair_service', 16)->default(0)->comment("");
            $table->decimal('discount_other_cost', 16)->default(0)->comment("");
            $table->decimal('discount_delivery_cost', 16)->default(0)->comment("");
            $table->decimal('extra_total', 16)->default(0)->comment("");
            $table->decimal('extra_product', 16)->default(0)->comment("");
            $table->decimal('extra_service_pack', 16)->default(0)->comment("");
            $table->decimal('extra_repair_service', 16)->default(0)->comment("");
            $table->decimal('extra_other_cost', 16)->default(0)->comment("");
            $table->decimal('extra_delivery_cost', 16)->default(0)->comment("");
            $table->decimal('discount_rate_total', 16)->default(0)->comment("");
            $table->decimal('discount_rate_product', 16)->default(0)->comment("");
            $table->decimal('discount_rate_service_pack', 16)->default(0)->comment("");
            $table->decimal('discount_rate_repair_service', 16)->default(0)->comment("");
            $table->decimal('discount_rate_other_cost', 16)->default(0)->comment("");
            $table->decimal('discount_rate_delivery_cost', 16)->default(0)->comment("");
            $table->decimal('net_price_total', 16)->default(0)->comment("");
            $table->decimal('net_price_product', 16)->default(0)->comment("");
            $table->decimal('net_price_service_pack', 16)->default(0)->comment("");
            $table->decimal('net_price_repair_service', 16)->default(0)->comment("");
            $table->decimal('net_price_other_cost', 16)->default(0)->comment("");
            $table->decimal('net_price_delivery_cost', 16)->default(0)->comment("");
            $table->decimal('after_discount_total', 16)->default(0)->comment("");
            $table->decimal('after_discount_percent', 5)->default(0)->comment("");
            $table->decimal('after_discount_product', 16)->default(0)->comment("");
            $table->decimal('after_discount_service_pack', 16)->default(0)->comment("");
            $table->decimal('after_discount_repair_service', 16)->default(0)->comment("");
            $table->decimal('after_discount_other_cost', 16)->default(0)->comment("");
            $table->decimal('after_discount_delivery_cost', 16)->default(0)->comment("");
            $table->decimal('before_vat_total', 16)->default(0)->comment("");
            $table->decimal('before_vat_product', 16)->default(0)->comment("");
            $table->decimal('before_vat_service_pack', 16)->default(0)->comment("");
            $table->decimal('before_vat_repair_service', 16)->default(0)->comment("");
            $table->decimal('before_vat_other_cost', 16)->default(0)->comment("");
            $table->decimal('before_vat_delivery_cost', 16)->default(0)->comment("");
            $table->decimal('commission_cost', 16)->default(0)->comment("");
            $table->decimal('commission_cost_percent', 5)->default(0)->comment("");
            $table->decimal('take_from_extra', 16)->default(0)->comment("");
            $table->decimal('vat_extra_cost_percent', 5)->default(0)->comment("");
            $table->decimal('vat_extra_cost', 16)->default(0)->comment("");
            $table->decimal('commission_cost_reduce', 16)->default(0)->comment("");
            $table->decimal('customer_extra_cost', 16)->default(0)->comment("");
            $table->decimal('customer_cost', 16)->default(0)->comment("");
            $table->decimal('tndn_tax', 16)->default(0)->comment("");
            $table->decimal('cptt_tax', 16)->default(0)->comment("");
            $table->decimal('cost_for_market_development', 16)->default(0)->comment("");
            $table->decimal('diff_department_lead_percent', 5)->default(0)->comment("");
            $table->decimal('diff_part_lead_percent', 5)->default(0)->comment("");
            $table->decimal('commission_department_lead_percent', 5)->default(0)->comment("");
            $table->decimal('commission_part_lead_percent', 5)->default(0)->comment("");
            $table->decimal('risk_fund', 16)->default(0)->comment("");
            $table->decimal('capital_cost', 16)->default(0)->comment("");
            $table->decimal('market_development_percent', 5)->default(0)->comment("");
            $table->decimal('market_development_cost', 16)->default(0)->comment("");
            $table->decimal('commission_get_percent', 5)->default(0)->comment("");
            $table->decimal('market_development_tax', 16)->default(0)->comment("");
            $table->decimal('employee_get_before_tndn', 16)->default(0)->comment("");
            $table->decimal('tndn', 16)->default(0)->comment("");
            $table->decimal('employee_get', 16)->default(0)->comment("");
            $table->decimal('gain_from_contract', 16)->default(0)->comment("");
            $table->decimal('sale_commission', 16)->default(0)->comment("");
            $table->decimal('commission_get', 16)->default(0)->comment("");
            $table->decimal('diff_employee_percent', 5)->default(0)->comment("");
            $table->decimal('diff_employee_amount', 16)->default(0)->comment("");
            $table->decimal('diff_department_lead_amount', 16)->default(0)->comment("");
            $table->decimal('diff_part_lead_amount', 16)->default(0)->comment("");
            $table->decimal('commission_employee_percent', 5)->default(0)->comment("");
            $table->decimal('commission_employee_amount', 16)->default(0)->comment("");
            $table->decimal('commission_department_lead_amount', 16)->default(0)->comment("");
            $table->decimal('commission_part_lead_amount', 16)->default(0)->comment("");
            $table->decimal('risk_fund_amount', 16)->default(0)->comment("");
            $table->decimal('total_contract_execution_costs', 16)->default(0)->comment("");
            $table->decimal('gross_profit', 16)->default(0)->comment("");
            $table->decimal('gross_profit_tax', 16)->default(0)->comment("");
            $table->decimal('contract_tndn', 16)->default(0)->comment("");
            $table->decimal('interest_after_tax', 16)->default(0)->comment("");
            $table->decimal('effective_performance_of_contract', 16)->default(0)->comment("");
            $table->longText('contract_execution_costs')->nullable()->comment("");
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
        Schema::dropIfExists('service_contract_accounting');
    }
}
