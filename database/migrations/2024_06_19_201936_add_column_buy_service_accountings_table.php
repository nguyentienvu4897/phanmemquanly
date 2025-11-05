<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnBuyServiceAccountingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('buy_service_accountings', function (Blueprint $table) {
            $table->bigInteger('insurance_principle_contract_id')->nullable();
            $table->string('insurance_principle_contract_code', 255)->nullable();
            $table->bigInteger('insurance_principle_form_id')->nullable();
            $table->string('insurance_principle_form_code', 255)->nullable();
            $table->bigInteger('insurance_principle_additional_id')->nullable();
            $table->string('insurance_principle_additional_code', 255)->nullable();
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
            $table->timestamp('approved_time')->nullable();
            $table->bigInteger('part_id')->nullable();
            $table->text('comment')->nullable();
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
            $table->bigInteger('cost_debt_id')->nullable();
            $table->bigInteger('work_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('buy_service_accountings', function (Blueprint $table) {
            $table->dropColumn([
                'insurance_principle_contract_id',
                'insurance_principle_contract_code',
                'insurance_principle_form_id',
                'insurance_principle_form_code',
                'insurance_principle_additional_id',
                'insurance_principle_additional_code',
                'revision_date',
                'supplier_code',
                'account_number',
                'tax_code',
                'account_name',
                'business_address',
                'bank_name',
                'customer_mobile',
                'bank_province_id',
                'bank_province_name',
                'bank_branch',
                'customer_contact_name',
                'customer_contact_phone',
                'customer_contact_email',
                'customer_agent_name',
                'customer_agent_position',
                'approved_time',
                'part_id',
                'comment',
                'contractable_type',
                'contractable_id',
                'buy_contract2_id',
                'buy_contract2_code',
                'insurance_fee',
                'insurance_vat_percent',
                'insurance_vat_money',
                'deductible_level',
                'total_insurance_number',
                'total_before_tax',
                'total_after_tax',
                'cost_debt_id',
                'work_id'
            ]);
        });
    }
}
