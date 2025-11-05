<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlertProjectContractsTable1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Schema::dropIfExists('project_contract_info_payments');
        Schema::dropIfExists('project_contracts');
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        Schema::create('project_contracts', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code')->nullable();
            $table->unsignedBigInteger('project_quotation_id');
            $table->foreign('project_quotation_id')->references('id')->on('project_quotations');

            $table->string('code_input')->comment('số hợp đồng');
            $table->text('note')->nullable();

            $table->unsignedBigInteger('customer_id');
            $table->foreign('customer_id')->references('id')->on('customers');
            $table->string('customer_name');
            $table->integer('customer_type');
            $table->string('customer_address')->nullable();
            $table->string('customer_contact_name')->nullable();
            $table->string('contact_address');
            $table->string('customer_contact_phone')->nullable();
            $table->string('invoice_export_address')->nullable();

            $table->unsignedBigInteger('customer_deputy_id');
            $table->string('deputy_name');
            $table->string('deputy_role');

            $table->string('account_number')->nullable();
            $table->string('account_name')->nullable();
            $table->string('bank_name')->nullable();
            $table->string('bank_branch')->nullable();
            $table->integer('bank_province_id')->nullable();

            $table->string('identity_card_number');
            $table->date('identity_card_date')->nullable();
            $table->string('identity_card_place')->nullable();

            $table->integer('price_type');
            $table->integer('status')->default(1);

            $table->unsignedBigInteger('approver_id');
            $table->foreign('approver_id')->references('id')->on('employees');
            $table->unsignedInteger('approver_role_id')->nullable();

            $table->unsignedBigInteger('company_account_id')->nullable();
            $table->foreign('company_account_id')->references('id')->on('company_accounts');
            $table->string('company_account_number')->nullable();
            $table->string('company_account_name')->nullable();
            $table->string('company_bank_name')->nullable();
            $table->string('company_bank_branch')->nullable();

            $table->integer('contract_type')->nullable();
            $table->longText('template')->nullable();

            $table->decimal('sale_invoice', 16,2)->comment('giảm giá đơn hàng')->default(0);
            $table->decimal('total_extra_cost', 16,2)->comment('tổng tiền Doanh số vượt trội')->default(0);
            $table->decimal('total_other_cost_value_extra', 16,2)->comment('Doanh số vượt trội trên chi phí')->default(0);

            $table->decimal('delivery_cost', 16,2)->comment('chi phí vận chuyển')->default(0);
            $table->decimal('delivery_cost_discount_percent', 5,2)->comment('% giảm giá vận chuyển')->default(0);
            $table->decimal('delivery_cost_discount', 16,2)->comment('giảm giá vận chuyển')->default(0);
            $table->decimal('delivery_cost_after_discount', 16,2)->comment('Chi phí vận chuyển sau giảm')->default(0);
            $table->decimal('delivery_cost_extra', 16,2)->comment('Doanh số vượt trội vận chuyển')->default(0);
            $table->decimal('delivery_cost_after_extra', 16,2)->comment('chi phí vận chuyển sau gửi')->default(0);
            $table->decimal('delivery_vat_percent', 5,2)->comment('% vat vận chuyển')->default(0);
            $table->decimal('delivery_vat_cost', 16,2)->comment('vat chi phí vận chuyển')->default(0);

            $table->decimal('total_extra_price', 16,2)->comment('Tổng tiền Doanh số vượt trội hợp đồng')->default(0);
            $table->decimal('total_discount_price', 16,2)->comment('Tổng giảm giá hợp đồng')->default(0);

            $table->decimal('vat_extra_cost_percent', 5,2)->comment('% Thuế Doanh số vượt trội')->default(0);
            $table->decimal('vat_extra_cost', 16,2)->comment('Thuế Doanh số vượt trội')->default(0);
            $table->decimal('commission_cost_percent', 5,2)->comment('% hoa hồng')->default(0);
            $table->decimal('commission_cost', 16,2)->comment('Hoa hồng')->default(0);

            $table->decimal('total_cost', 16,2)->comment('Thành tiền hàng hóa')->default(0);
            $table->decimal('cost_after_sale', 16,2)->comment('Thành tiền hàng hóa sau giảm')->default(0);
            $table->decimal('cost_after_extra', 16,2)->comment('Thành tiền hàng hóa sau Doanh số vượt trội')->default(0);
            $table->decimal('cost_before_vat', 16,2)->comment('Thành tiền hàng hóa trước VAT')->default(0);
            $table->decimal('vat_cost', 16,2)->comment(' VAT hàng hóa')->default(0);
            $table->decimal('cost_after_vat', 16,2)->comment('Thành tiền hàng hóa sau thuế')->default(0);

            $table->decimal('total_other_cost_before_discount', 16,2)->comment('Thành tiền chi phí')->default(0);
            $table->decimal('total_other_cost_after_discount', 16,2)->comment('Thành tiền chi phí sau giảm')->default(0);
            $table->decimal('total_other_cost_before_vat', 16,2)->comment('Thành tiền chi phí trước VAT')->default(0);
            $table->decimal('total_other_cost_vat', 16,2)->comment('VAT chi phí')->default(0);
            $table->decimal('total_other_cost_after_vat', 16,2)->comment('Thành tiền chi phí sau VAT')->default(0);

            $table->decimal('total_without_vat', 16,2)->comment('Tổng giá trị hđ trước thuế')->default(0);
            $table->decimal('total_vat_cost', 16,2)->comment('Tổng vat')->default(0);
            $table->decimal('payed_cost', 16,2)->comment('Tổng giá trị hợp đồng')->default(0);

            $table->timestamp('approved_time')->nullable();
            $table->string('approve_comment')->nullable();
            $table->date('valid_date')->nullable();
            $table->string('valid_comment')->nullable();

            $table->unsignedBigInteger('company_id')->nullable();
            $table->foreign('company_id')->references('id')->on('companies');

            $table->unsignedBigInteger('department_id')->nullable();
            $table->foreign('department_id')->references('id')->on('departments');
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
        //
    }
}
