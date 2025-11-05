<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInlandBuyContracts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inland_buy_contracts', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->string('code')->unique();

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

            $table->unsignedBigInteger('approver_id');
            $table->foreign('approver_id')->references('id')->on('employees');
            $table->unsignedBigInteger('approver_role_id');
            $table->foreign('approver_role_id')->references('id')->on('roles');
            $table->string('approver_role');

            $table->longText('template');

            $table->decimal('total_cost', 16, 4);
            $table->integer('vat_percent');
            $table->decimal('vat_cost', 16, 4);
            $table->decimal('payed_cost', 16, 4);

            $table->integer('status');

            $table->string('comment')->nullable();
            $table->dateTime('approved_time')->nullable();

            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('created_by')->references('id')->on('employees');
            $table->foreign('updated_by')->references('id')->on('employees');

            $table->string('account_name')->nullable();
            $table->string('account_number')->nullable();
            $table->string('bank_name')->nullable();
            $table->unsignedBigInteger('bank_province_id')->nullable();
            $table->foreign('bank_province_id')->references('id')->on('provinces');
            $table->string('bank_branch')->nullable();

            $table->string('company_account_number')->default('');
            $table->string('company_account_name')->default('');
            $table->string('company_bank_name')->default('');
            $table->string('company_bank_branch')->default('');

            $table->unsignedBigInteger('company_account_id');
            $table->foreign('company_account_id')->references('id')->on('company_accounts');

            $table->string('company_name')->default('');
            $table->string('company_phone')->default('');
            $table->string('company_address')->default('');
            $table->string('company_tax_code')->default('');

            $table->unsignedBigInteger('supplier_bank_id')->nullable();
            $table->foreign('supplier_bank_id')->references('id')->on('supplier_banks');
            $table->string('swift_code')->nullable();
            $table->string('bic_code')->nullable();
            $table->string('iban')->nullable();
            $table->string('bank_address')->nullable();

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
        Schema::dropIfExists('inland_buy_contracts');
    }
}
