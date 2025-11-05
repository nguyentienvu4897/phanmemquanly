<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateServiceContracts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('service_contracts', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->string('code')->unique();
            $table->integer('price_type');

            $table->unsignedBigInteger('customer_id');
            $table->foreign('customer_id')->references('id')->on('customers');

            $table->string('customer_name');
            $table->integer('customer_type');

            $table->string('identity_card_number');
            $table->date('identity_card_date')->nullable();
            $table->string('deputy_name')->nullable();
            $table->string('deputy_role')->nullable();
            $table->string('task')->nullable();
            $table->string('account_number')->nullable();
            $table->string('account_name')->nullable();
            $table->string('bank_name')->nullable();
            $table->string('bank_branch')->nullable();
            $table->string('customer_address')->nullable();
            $table->unsignedBigInteger('bank_province_id')->nullable();
            $table->foreign('bank_province_id')->references('id')->on('provinces');

            $table->string('customer_contact_name')->nullable();
            $table->string('customer_contact_phone')->nullable();
            $table->string('contact_address')->nullable();
            $table->string('invoice_export_address')->nullable();

            $table->decimal('sale_invoice', 16, 2)->default(0);
            $table->decimal('total_extra_cost', 16, 2)->default(0);
            $table->decimal('vat_extra_cost_percent', 5, 2)->default(0);
            $table->decimal('vat_extra_cost', 16, 2)->default(0);
            $table->decimal('commission_cost_percent', 5, 2)->default(0);
            $table->decimal('commission_cost', 16, 2)->default(0);
            $table->decimal('product_price', 16, 2)->default(0);
            $table->decimal('work_price', 16, 2)->default(0);
            $table->decimal('sum_cost', 16, 2)->default(0);
            $table->decimal('total_price', 16, 2)->default(0);
            $table->decimal('cost_after_sale', 16, 2)->default(0);
            $table->decimal('cost_after_commission', 16, 2)->default(0);
            $table->decimal('cost_before_vat', 16, 2)->default(0);

            $table->decimal('vat_percent', 5, 2)->default(0);
            $table->decimal('vat_cost', 16, 2)->default(0);
            $table->decimal('payed_cost', 16, 2)->default(0);

            $table->unsignedBigInteger('approver_id')->nullable();
            $table->foreign('approver_id')->references('id')->on('employees');
            $table->dateTime('approved_date')->nullable();

            $table->unsignedBigInteger('customer_deputy_id')->nullable();
            $table->foreign('customer_deputy_id')->references('id')->on('customer_deputies');

            $table->integer('status')->nullable();
            $table->string('code_input');
            $table->unsignedBigInteger('identity_card_place')->nullable();
            $table->foreign('identity_card_place')->references('id')->on('provinces');
            $table->string('approve_comment')->nullable();
            $table->string('note')->nullable();

            $table->string('company_account_number')->nullable();
            $table->string('company_account_name')->nullable();
            $table->string('company_bank_name')->nullable();
            $table->string('company_bank_branch')->nullable();
            $table->unsignedBigInteger('company_account_id')->nullable();
            $table->foreign('company_account_id')->references('id')->on('company_accounts');

            $table->integer('contract_type');
            $table->longText('template');

            $table->string('company_name')->nullable();
            $table->string('company_phone')->nullable();
            $table->string('company_address')->nullable();
            $table->string('company_tax_code')->nullable();

            $table->string('approver_role')->nullable();
            $table->unsignedBigInteger('approver_role_id')->nullable();
            $table->foreign('approver_role_id')->references('id')->on('roles');

            $table->date('valid_date')->nullable();
            $table->unsignedBigInteger('valid_approver_id')->nullable();
            $table->foreign('valid_approver_id')->references('id')->on('employees');
            $table->string('valid_approve_document')->nullable();
            $table->string('valid_comment')->nullable();

            $table->integer('count');

            $table->unsignedBigInteger('department_id')->nullable();
            $table->foreign('department_id')->references('id')->on('departments');
            $table->string('department_name')->nullable();

            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('created_by')->references('id')->on('employees');
            $table->foreign('updated_by')->references('id')->on('employees');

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
        Schema::dropIfExists('service_contracts');
    }
}
