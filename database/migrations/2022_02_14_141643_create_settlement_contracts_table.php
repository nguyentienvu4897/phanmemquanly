<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSettlementContractsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('settlement_contracts', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code');
            $table->unsignedSmallInteger('status');
            $table->unsignedBigInteger('contractable_id');
            $table->string('contractable_type');
            $table->string('contract_code');
            $table->unsignedBigInteger('customer_id');
            $table->string('customer_name');
            $table->string('customer_address')->nullable();
            $table->string('customer_mobile')->nullable();
            $table->string('identity_card_number')->nullable();
            $table->string('employee_name')->nullable();
            $table->string('department_name')->nullable();
            $table->decimal('actual_revenue', 16)->default(0)->comment('Doanh thu thực xuất');
            $table->decimal('actual_amount', 16)->default(0)->comment('Số tiền thực thu');
            $table->decimal('amount_owed', 16)->default(0)->comment('Số tiền còn nợ');
            $table->date('handover_date')->nullable()->comment('Ngày bàn giao nghiệm thu');
            $table->date('latest_payment_date')->nullable()->comment('Ngày thanh toán cuối cùng');
            $table->unsignedInteger('days_overdue')->default(0)->comment('Số ngày thanh toán quá hạn');
            $table->boolean('calculate_interest')->default(false)->comment('Tính lãi và hưởng hoa hồng tăng 1 bậc');
            $table->decimal('amount_calculate_interest', 16)->default(0)->comment('Số tiền tính lãi');
            $table->unsignedInteger('number_days_calculate_interest')->default(0)->comment('Số ngày tính lãi');
            $table->decimal('interest_rate', 5)->default(0)->comment('Lãi suất');
            $table->decimal('receive_percent', 5)->default(0)->comment('% hưởng hoa hồng quý');
            $table->decimal('amount_interest', 16)->default(0)->comment('Số tiền lãi phải trả');
            $table->text('note')->nullable();
            $table->unsignedBigInteger('approver_id')->nullable();
            $table->dateTime('approved_time')->nullable();
            $table->string('approved_comment')->nullable();
            $table->unsignedBigInteger('company_id');
            $table->unsignedBigInteger('department_id');
            $table->unsignedBigInteger('part_id');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by');
            $table->timestamps();
        });

        Schema::create('settlement_contract_detail', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('settlement_contract_id');
            $table->unsignedBigInteger('contractable_id');
            $table->string('contractable_type');
            $table->decimal('price_total', 16)->default(0)->comment("Giá công ty công bố");
            $table->decimal('price_product', 16)->default(0)->comment("Hàng hóa");
            $table->decimal('price_service_pack', 16)->default(0)->comment("Gói dịch vụ");
            $table->decimal('price_repair_service', 16)->default(0)->comment("Dịch vụ sửa chữa");
            $table->decimal('price_other_cost', 16)->default(0)->comment("Chi phí");
            $table->decimal('price_delivery_cost', 16)->default(0)->comment("Vận chuyển");
            $table->decimal('extra_total', 16)->default(0)->comment("Tổng Doanh số vượt trội");
            $table->decimal('extra_product', 16)->default(0)->comment("Doanh số vượt trội hàng hóa");
            $table->decimal('extra_service_pack', 16)->default(0)->comment("Doanh số vượt trội gói dịch vụ");
            $table->decimal('extra_repair_service', 16)->default(0)->comment("Doanh số vượt trội dịch vụ sửa chữa");
            $table->decimal('extra_other_cost', 16)->default(0)->comment("Doanh số vượt trội chi phí");
            $table->decimal('extra_delivery_cost', 16)->default(0)->comment("Doanh số vượt trội vận chuyển");
            $table->decimal('discount_total', 16)->default(0)->comment("Tổng giảm giá");
            $table->decimal('discount_product', 16)->default(0)->comment("Giảm giá hàng hóa");
            $table->decimal('discount_service_pack', 16)->default(0)->comment("Giảm giá gói dịch vụ");
            $table->decimal('discount_repair_service', 16)->default(0)->comment("Giảm giá dịch vụ sửa chữa");
            $table->decimal('discount_other_cost', 16)->default(0)->comment("Giảm giá chi phí");
            $table->decimal('discount_delivery_cost', 16)->default(0)->comment("Giảm giá vận chuyển");
            $table->decimal('before_vat_total', 16)->default(0)->comment("Giá trị hợp đồng trước thuế");
            $table->decimal('before_vat_product', 16)->default(0)->comment("Giá trị hàng hóa trước thuế");
            $table->decimal('before_vat_service_pack', 16)->default(0)->comment("Giá trị gói dịch vụ trước thuế");
            $table->decimal('before_vat_repair_service', 16)->default(0)->comment("Giá trị dịch vụ sửa chữa trước thuế");
            $table->decimal('before_vat_other_cost', 16)->default(0)->comment("Giá trị chi phí trước thuế");
            $table->decimal('before_vat_delivery_cost', 16)->default(0)->comment("Giá trị vận chuyển trước thuế");
            $table->decimal('discount_rate_total', 16)->default(0)->comment("Tổng Định mức đàm phán giá");
            $table->decimal('discount_rate_product', 16)->default(0)->comment("Định mức đàm phán giá hàng hóa");
            $table->decimal('discount_rate_service_pack', 16)->default(0)->comment("Định mức đàm phán giá gói dịch vụ");
            $table->decimal('discount_rate_repair_service', 16)->default(0)->comment("Định mức đàm phán giá dịch vụ sửa chữa");
            $table->decimal('discount_rate_other_cost', 16)->default(0)->comment("Định mức đàm phán giá chi phí");
            $table->decimal('discount_rate_delivery_cost', 16)->default(0)->comment("Định mức đàm phán giá vận chuyển");
            $table->decimal('net_price_total', 16)->default(0)->comment("Tổng giá net thu về");
            $table->decimal('net_price_product', 16)->default(0)->comment("Giá net hàng hóa");
            $table->decimal('net_price_service_pack', 16)->default(0)->comment("Giá net gói dịch vụ");
            $table->decimal('net_price_repair_service', 16)->default(0)->comment("Giá net dịch vụ sửa chữa");
            $table->decimal('net_price_other_cost', 16)->default(0)->comment("Giá net chi phí");
            $table->decimal('net_price_delivery_cost', 16)->default(0)->comment("Giá net vận chuyển");
            $table->decimal('commission_cost', 16)->default(0)->comment("Giá trị hoa hồng khách hàng");
            $table->decimal('commission_cost_percent', 5)->default(0)->comment("Phần trăm hoa hồng khách hàng");
            $table->decimal('take_from_extra', 16)->default(0)->comment("Thu phần Doanh số vượt trội");
            $table->decimal('vat_extra_cost_percent', 5)->default(0)->comment("Phần trăm thuế Doanh số vượt trội");
            $table->decimal('vat_extra_cost', 16)->default(0)->comment("Thuế Doanh số vượt trội");
            $table->decimal('commission_cost_reduce', 16)->default(0)->comment("Hoa hồng khấu trừ phần gửi");
            $table->decimal('customer_extra_cost', 16)->default(0)->comment("Trả Doanh số vượt trội");
            $table->decimal('customer_cost', 16)->default(0)->comment("Tổng KD phải trả khách hàng");
            $table->decimal('market_development_percent', 5)->default(0)->comment("Phần trăm Thưởng NVKD");
            $table->decimal('market_development_cost', 16)->default(0)->comment("Thưởng NVKD");
            $table->decimal('tndn_tax', 16)->default(0)->comment("Thuế TNCN tạm tính");
            $table->decimal('tndn', 16)->default(0)->comment("Thu nhập doanh nghiệp");
            $table->decimal('cptt_tax', 16)->default(0)->comment("Thuế Thưởng NVKD");
            $table->decimal('market_development_tax', 16)->default(0)->comment("Thuế Thưởng NVKD");
            $table->decimal('employee_get_before_tndn', 16)->default(0)->comment("Chi phí kinh doanh được hưởng");
            $table->decimal('employee_get', 16)->default(0)->comment("Thưởng định mức");
            $table->decimal('gain_from_contract', 16)->default(0)->comment("Tổng hợp đồng thu về");
            $table->decimal('sale_commission', 16)->default(0)->comment("Doanh số tính thưởng năng suất");
            $table->decimal('commission_get_percent', 5)->default(0)->comment("Phần trăm Thưởng năng suất");
            $table->decimal('commission_get', 16)->default(0)->comment("Thưởng năng suất");
            $table->decimal('capital_cost', 16)->default(0)->comment("Giá vốn");
            $table->decimal('total_contract_execution_costs', 16)->default(0)->comment("Chi phí thực hiện hợp đồng");
            $table->longText('contract_execution_costs')->nullable()->comment("Chi tiết các chi phí thực hiện hợp đồng, lưu dạng json");
            $table->decimal('gross_profit', 16)->default(0)->comment("Lợi nhuận gộp XĐKQKD");
            $table->decimal('gross_profit_tax', 16)->default(0)->comment("Lợi nhuận gộp tính thuế");
            $table->decimal('contract_tndn', 16)->default(0)->comment("Thuế TNCN tạm tính (hợp đồng)");
            $table->decimal('interest_after_tax', 16)->default(0)->comment("Lãi sau thuế XĐ KQKD");
            $table->decimal('effective_performance_of_contract', 16)->default(0)->comment("Hiệu quả thực hiện hợp đồng");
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
        Schema::dropIfExists('settlement_contracts');
//        Schema::dropIfExists('settlement_contract_detail');
    }
}
