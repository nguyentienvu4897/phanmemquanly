<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateImportRecordsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('import_records', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code')->unique();
            $table->integer('supplier_id');
            $table->string('supplier_name')->nullable();
            $table->string('supplier_address')->nullable();
            $table->string('supplier_mobile')->nullable();
            $table->string('supplier_fax')->nullable();
            $table->string('supplier_tax_code')->nullable();
            $table->tinyInteger('supplier_type')->nullable();
            $table->integer('deputy_id')->nullable();
            $table->string('deputy_name')->nullable();
            $table->string('deputy_role')->nullable();
            $table->integer('approver_id')->nullable();
            $table->integer('approver_role_id')->nullable();
            $table->string('approver_role')->nullable();
            $table->datetime('approved_time')->nullable();
            $table->string('comment')->nullable();
            $table->string('currency')->nullable();
            $table->string('note')->nullable();
            $table->string('lang')->nullable();
            $table->text('template')->nullable();
            $table->decimal('total_product_cost', 16, 2)->nullable();
            $table->decimal('sum_cost', 16, 2)->nullable();
            $table->decimal('payed_cost', 16, 2)->nullable();
            $table->tinyInteger('status');
            $table->string('company_account_number')->nullable();
            $table->string('company_account_name')->nullable();
            $table->string('company_bank_name')->nullable();
            $table->string('company_bank_branch')->nullable();
            $table->integer('company_account_id')->nullable();
            $table->string('company_name')->nullable();
            $table->string('company_phone')->nullable();
            $table->string('company_address')->nullable();
            $table->string('company_tax_code')->nullable();
            $table->string('swift_code')->nullable();
            $table->string('bic_code')->nullable();
            $table->string('iban')->nullable();
            $table->integer('supplier_bank_id')->nullable();
            $table->string('account_name')->nullable();
            $table->string('account_number')->nullable();
            $table->string('bank_name')->nullable();
            $table->integer('bank_province_id')->nullable();
            $table->string('bank_branch')->nullable();
            $table->text('attachments')->nullable();
            $table->integer('created_by');
            $table->integer('updated_by')->nullable();
            $table->decimal('sale_invoice', 16, 2);
            $table->integer('first_approver_id')->nullable();
            $table->dateTime('first_received_time')->nullable();
            $table->integer('parent_id')->nullable();
            $table->string('parent_code')->nullable();
            $table->integer('type');
            $table->integer('currency_id')->nullable();
            $table->dateTime('date')->nullable();
            $table->dateTime('received_time')->nullable();
            $table->text('search')->nullable();
            $table->integer('signer_id')->nullable();
            $table->integer('signer_role_id')->nullable();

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
        Schema::dropIfExists('import_records');
    }
}
