<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInsurancePrincipleContractsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('insurance_principle_contracts', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code', 255);
            $table->decimal('premium_rate', 16, 2)->nullable();
            $table->date('contract_signing_date')->nullable();
            $table->bigInteger('supplier_id')->nullable();
            $table->string('account_number', 255)->nullable();
            $table->string('tax_code', 255)->nullable();
            $table->string('account_name', 255)->nullable();
            $table->string('business_address', 255)->nullable();
            $table->string('bank_name', 255)->nullable();
            $table->string('customer_mobile', 255)->nullable();
            $table->bigInteger('bank_province_id')->nullable();
            $table->string('bank_branch', 255)->nullable();
            $table->string('customer_contact_name', 255)->nullable();
            $table->string('customer_contact_phone', 255)->nullable();
            $table->string('customer_contact_email', 255)->nullable();
            $table->string('customer_agent_name', 255)->nullable();
            $table->string('customer_agent_position', 255)->nullable();
            $table->string('code_input', 255)->nullable();
            $table->string('note', 255)->nullable();
            $table->mediumInteger('status')->nullable();
            $table->mediumInteger('type')->nullable();
            $table->bigInteger('created_by')->nullable();
            $table->bigInteger('updated_by')->nullable();
            $table->bigInteger('approved_by')->nullable();
            $table->text('attachments')->nullable();
            $table->timestamp('approved_time')->nullable();
            $table->bigInteger('company_id')->nullable();
            $table->bigInteger('department_id')->nullable();
            $table->bigInteger('part_id')->nullable();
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
        Schema::dropIfExists('insurance_principle_contracts');
    }
}
