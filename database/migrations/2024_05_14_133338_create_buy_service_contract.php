<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBuyServiceContract extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('buy_service_contracts', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code')->nullable();
            $table->bigInteger('supplier_id');
            $table->string('supplier_name')->nullable();
            $table->string('supplier_address')->nullable();
            $table->string('supplier_mobile')->nullable();
            $table->string('supplier_fax')->nullable();
            $table->string('supplier_tax_code')->nullable();
            $table->tinyInteger('supplier_type')->nullable();
            $table->bigInteger('deputy_id')->nullable();
            $table->string('deputy_name')->nullable();
            $table->string('deputy_role')->nullable();
            $table->bigInteger('approver_id')->nullable();
            $table->bigInteger('approver_role_id')->nullable();
            $table->bigInteger('approver_role')->nullable();
            $table->dateTime('approved_time')->nullable();
            $table->text('comment')->nullable();
            $table->text('note')->nullable();
            $table->string('lang')->nullable();
            $table->longText('template')->nullable();
            $table->float('payed_cost')->default(0);
            $table->tinyInteger('status')->default(0);
            $table->string('company_account_number')->nullable();
            $table->string('company_account_name')->nullable();
            $table->string('company_bank_name')->nullable();
            $table->string('company_bank_branch')->nullable();
            $table->bigInteger('company_account_id')->nullable();
            $table->string('company_name')->nullable();
            $table->string('company_phone')->nullable();
            $table->string('company_address')->nullable();
            $table->string('company_tax_code')->nullable();
            $table->string('swift_code')->nullable();
            $table->string('bic_code')->nullable();
            $table->string('iban')->nullable();
            $table->string('bank_address')->nullable();
            $table->bigInteger('supplier_bank_id')->nullable();
            $table->string('account_name')->nullable();
            $table->string('account_number')->nullable();
            $table->string('bank_name')->nullable();
            $table->bigInteger('bank_province_id')->nullable();
            $table->string('bank_branch')->nullable();
            $table->text('attachments')->nullable();
            $table->text('summary')->nullable();
            $table->integer('signer_id')->nullable();
            $table->integer('signer_role_id')->nullable();
            $table->bigInteger('created_by');
            $table->bigInteger('updated_by');
            $table->bigInteger('company_id');
            $table->bigInteger('department_id');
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
        Schema::dropIfExists('buy_service_contracts');
    }
}
