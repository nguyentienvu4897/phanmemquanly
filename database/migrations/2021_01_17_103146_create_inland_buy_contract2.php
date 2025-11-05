<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInlandBuyContract2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inland_buy_contract2', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code')->unique();

            $table->unsignedBigInteger('inland_order_summary2_id');
            $table->foreign('inland_order_summary2_id')->references('id')->on('inland_order_summary2');
            $table->unsignedBigInteger('supplier_id');
            $table->foreign('supplier_id')->references('id')->on('suppliers');

            $table->string('supplier_name');
            $table->string('supplier_address');
            $table->string('supplier_mobile')->nullable();
            $table->string('supplier_fax')->nullable();
            $table->string('supplier_tax_code')->nullable();
            $table->integer('supplier_type');

            $table->unsignedBigInteger('deputy_id')->nullable();
            $table->foreign('deputy_id')->references('id')->on('supplier_deputies');
            $table->string('deputy_name')->nullable();
            $table->string('deputy_role')->nullable();

            $table->unsignedBigInteger('approver_id')->nullable();
            $table->foreign('approver_id')->references('id')->on('employees');
            $table->unsignedBigInteger('approver_role_id')->nullable();
            $table->foreign('approver_role_id')->references('id')->on('roles');
            $table->string('approver_role')->nullable();
            $table->dateTime('approved_time')->nullable();
            $table->string('comment')->nullable();

            $table->string('note')->nullable();
            $table->integer('contract_type');
            $table->longText('template');

            $table->decimal('total_cost', 16, 2);
            $table->decimal('vat_percent', 6, 2);
            $table->decimal('vat_cost', 16, 2);
            $table->decimal('payed_cost', 16, 2);

            $table->integer('status');

            $table->string('company_account_number')->nullable();
            $table->string('company_account_name')->nullable();
            $table->string('company_bank_name')->nullable();
            $table->string('company_bank_branch')->nullable();
            $table->unsignedBigInteger('company_account_id')->nullable();
            $table->foreign('company_account_id')->references('id')->on('company_accounts');

            $table->string('company_name')->default('');
            $table->string('company_phone')->default('');
            $table->string('company_address')->default('');
            $table->string('company_tax_code')->default('');

            $table->string('swift_code')->default('');
            $table->string('bic_code')->default('');
            $table->string('iban')->default('');
            $table->string('bank_address')->default('');

            $table->unsignedBigInteger('supplier_bank_id')->nullable();
            $table->foreign('supplier_bank_id')->references('id')->on('supplier_banks');
            $table->string('account_name')->nullable();
            $table->string('account_number')->nullable();
            $table->string('bank_name')->nullable();
            $table->unsignedBigInteger('bank_province_id')->nullable();
            $table->foreign('bank_province_id')->references('id')->on('provinces');
            $table->string('bank_branch')->nullable();

            $table->text('attachments')->nullable();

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
        Schema::dropIfExists('inland_buy_contract2');
    }
}
