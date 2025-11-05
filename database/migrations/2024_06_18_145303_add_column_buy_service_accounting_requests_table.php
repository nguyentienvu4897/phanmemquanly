<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnBuyServiceAccountingRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('buy_service_accounting_requests', function (Blueprint $table) {
            $table->bigInteger('insurance_principle_contract_id')->nullable();
            $table->string('insurance_principle_contract_code', 255)->nullable();
            $table->bigInteger('insurance_principle_form_id')->nullable();
            $table->string('insurance_principle_form_code', 255)->nullable();
            $table->bigInteger('insurance_principle_additional_id')->nullable();
            $table->string('insurance_principle_additional_code', 255)->nullable();
            $table->dateTime('accounting_date')->nullable();
            $table->date('revision_date')->nullable();
            $table->string('supplier_code', 255)->nullable();
            $table->string('account_number', 255)->nullable();
            $table->string('tax_code', 255)->nullable();
            $table->string('account_name', 255)->nullable();
            $table->string('business_address', 255)->nullable();
            $table->string('bank_name', 255)->nullable();
            $table->string('customer_mobile', 255)->nullable();
            $table->bigInteger('bank_province_id')->nullable();
            $table->string('bank_province_name', 255)->nullable();
            $table->string('bank_branch', 255)->nullable();
            $table->string('customer_contact_name', 255)->nullable();
            $table->string('customer_contact_phone', 255)->nullable();
            $table->string('customer_contact_email', 255)->nullable();
            $table->string('customer_agent_name', 255)->nullable();
            $table->string('customer_agent_position', 255)->nullable();
            $table->bigInteger('part_id')->nullable();
            // $table->text('comment')->nullable();
            $table->string('contractable_type', 255)->nullable();
            $table->bigInteger('contractable_id')->nullable();
            $table->bigInteger('buy_contract2_id')->nullable();
            $table->string('buy_contract2_code', 255)->nullable();
            $table->decimal('insurance_fee', 10, 2)->nullable();
            $table->decimal('insurance_vat_percent', 10, 2)->nullable();
            $table->decimal('insurance_vat_money', 10, 2)->nullable();
            $table->decimal('deductible_level', 10, 2)->nullable();
            $table->decimal('total_insurance_number', 10, 2)->nullable();
            $table->decimal('total_before_tax', 10, 2)->nullable();
            $table->decimal('total_after_tax', 10, 2)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('buy_service_accounting_requests', function (Blueprint $table) {
            $table->dropColumn('insurance_principle_form_id');
            $table->dropColumn('insurance_principle_form_code');
            $table->dropColumn('insurance_principle_additional_id');
            $table->dropColumn('insurance_principle_additional_code');
            $table->dropColumn('accounting_date');
            $table->dropColumn('revision_date');
            $table->dropColumn('supplier_code');
            $table->dropColumn('account_number');
            $table->dropColumn('tax_code');
            $table->dropColumn('account_name');
            $table->dropColumn('business_address');
            $table->dropColumn('bank_name');
            $table->dropColumn('customer_mobile');
            $table->dropColumn('bank_province_id');
            $table->dropColumn('bank_province_name');
            $table->dropColumn('bank_branch');
            $table->dropColumn('customer_contact_name');
            $table->dropColumn('customer_contact_phone');
            $table->dropColumn('customer_contact_email');
            $table->dropColumn('customer_agent_name');
            $table->dropColumn('customer_agent_position');
            $table->dropColumn('part_id');
            $table->dropColumn('comment');
            $table->dropColumn('contractable_type');
            $table->dropColumn('contractable_id');
            $table->dropColumn('buy_contract2_id');
            $table->dropColumn('buy_contract2_code');
            $table->dropColumn('insurance_fee');
            $table->dropColumn('insurance_vat_percent');
            $table->dropColumn('insurance_vat_money');
            $table->dropColumn('deductible_level');
            $table->dropColumn('total_insurance_number');
            $table->dropColumn('total_before_tax');
            $table->dropColumn('total_after_tax');
        });
    }
}
