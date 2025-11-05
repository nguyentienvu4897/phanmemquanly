<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFirmContractsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('firm_contracts', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('firm_quotation_id');
            $table->string('code')->unique();
            $table->string('code_input');
            $table->string('note')->nullable();
            $table->integer('price_type');
            $table->unsignedMediumInteger('status');
            $table->unsignedMediumInteger('guarantee')->default(0)->nullable();
            $table->boolean('need_install');
            $table->boolean('has_invoice');

            $table->unsignedBigInteger('customer_id');
            $table->string('customer_name');
            $table->unsignedMediumInteger('customer_type');
            $table->string('customer_address')->nullable();
            $table->string('customer_mobile')->nullable();
            $table->string('customer_fax')->nullable();
            $table->string('customer_contact_name')->nullable();
            $table->string('contact_address')->nullable();
            $table->string('customer_contact_phone')->nullable();

            $table->unsignedBigInteger('customer_deputy_id');
            $table->string('deputy_name');
            $table->string('deputy_role');

            $table->string('account_number')->nullable();
            $table->string('account_name')->nullable();
            $table->string('bank_name')->nullable();
            $table->string('bank_branch')->nullable();
            $table->unsignedInteger('bank_province_id')->nullable();

            $table->string('identity_card_number');
            $table->string('identity_card_date')->nullable();
            $table->unsignedMediumInteger('identity_card_place')->nullable();

            $table->unsignedBigInteger('signer_id');
            $table->unsignedBigInteger('signer_role_id');

            $table->unsignedBigInteger('company_account_id');
            $table->string('company_account_number')->nullable();
            $table->string('company_account_name')->nullable();
            $table->string('company_bank_name')->nullable();
            $table->string('company_bank_branch')->nullable();

            $table->longText('template')->nullable();
            $table->longText('template_print_product')->nullable();

            $table->decimal('total_product_cost', 16)->default(0);
            $table->decimal('total_product_extra', 16)->default(0);
            $table->decimal('total_product_discount', 16)->default(0);
            $table->decimal('total_product_before_vat', 16)->default(0);
            $table->decimal('total_product_vat', 16)->default(0);
            $table->decimal('total_product_after_vat', 16)->default(0);

            $table->decimal('total_revenue_cost', 16)->default(0);
            $table->decimal('total_revenue_extra', 16)->default(0);
            $table->decimal('total_revenue_discount', 16)->default(0);
            $table->decimal('total_revenue_before_vat', 16)->default(0);
            $table->decimal('total_revenue_vat', 16)->default(0);
            $table->decimal('total_revenue_after_vat', 16)->default(0);

            $table->decimal('total_other_cost', 16)->default(0);
            $table->decimal('total_other_extra', 16)->default(0);
            $table->decimal('total_other_discount', 16)->default(0);
            $table->decimal('total_other_before_vat', 16)->default(0);
            $table->decimal('total_other_vat', 16)->default(0);
            $table->decimal('total_other_after_vat', 16)->default(0);

            $table->decimal('delivery_cost', 16)->default(0);
            $table->decimal('delivery_extra', 16)->default(0);
            $table->decimal('delivery_discount_percent', 5)->default(0);
            $table->decimal('delivery_discount', 16)->default(0);
            $table->decimal('delivery_before_vat', 16)->default(0);
            $table->decimal('delivery_vat_percent', 5)->default(0);
            $table->decimal('delivery_vat', 16)->default(0);
            $table->decimal('delivery_after_vat', 16)->default(0);

            $table->decimal('total_cost', 16)->default(0);
            $table->decimal('total_extra', 16)->default(0);
            $table->decimal('total_discount', 16)->default(0);
            $table->decimal('total_before_vat', 16)->default(0);
            $table->decimal('total_vat', 16)->default(0);
            $table->decimal('total_after_vat', 16)->default(0);

            $table->decimal('vat_extra_cost_percent', 5)->default(0);
            $table->decimal('vat_extra_cost', 16)->default(0);

            $table->decimal('total_market_costs_percent', 5)->default(0);
            $table->decimal('total_market_costs', 16)->default(0);
            $table->text('market_costs')->nullable();

            $table->unsignedBigInteger('approver_id');
            $table->dateTime('approved_time')->nullable();

            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('company_id')->nullable();
            $table->unsignedBigInteger('department_id')->nullable();
            $table->unsignedBigInteger('part_id')->nullable();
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
        Schema::dropIfExists('firm_contracts');
    }
}
