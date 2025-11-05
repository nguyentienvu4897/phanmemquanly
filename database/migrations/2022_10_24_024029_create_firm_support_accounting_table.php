<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFirmSupportAccountingTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('firm_support_accounting', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('contractable_id');
            $table->string('contractable_type');
            $table->string('source_of_capital')->nullable();
            $table->decimal('minimum_effective_performance_of_contract', 5)->default(0);
            $table->decimal('actual_effective_performance_of_contract', 5)->default(0);
            $table->unsignedSmallInteger('status')->default(1)->comment('1: chờ duyệt, 2: đã duyệt');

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

            $table->decimal('total_vat', 16)->default(0)->comment('Thuế VAT');
            $table->decimal('total_after_vat', 16)->default(0)->comment('Giá trị hợp đồng sau thuế');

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

            $table->decimal('market_costs_percent',5)->default(0)->comment('% Thưởng NVKD');
            $table->decimal('total_market_costs',16)->default(0)->comment('Thưởng NVKD');
            $table->text('market_costs')->nullable()->comment('Chi tiê Thưởng NVKD');

            $table->decimal('adjust_price_before_vat', 16)->default(0)->comment('Doanh số vượt trội trước thuế');
            $table->decimal('adjust_price_discount', 16)->default(0)->comment('Giảm giá phần Doanh số vượt trội');
            $table->decimal('adjust_price_market_cost', 16)->default(0)->comment('Thưởng NVKD phần Doanh số vượt trội');
            $table->decimal('vat_extra_cost_percent', 5)->default(0)->comment('% Thuế TNCN tạm tính');
            $table->decimal('vat_extra_cost', 16)->default(0)->comment('Thuế TNCN tạm tính');
            $table->decimal('adjust_price_after_vat', 16)->default(0)->comment('Doanh số vượt trội còn lại sau thuế');

            $table->decimal('market_cost_fo_business_percent', 5)->default(0)->comment("% Còn lại sau đàm phán trước thuế");
            $table->decimal('market_cost_fo_business', 16)->default(0)->comment("Thưởng NVKD cho kinh doanh");
            $table->decimal('cost_for_market_cost', 16)->default(0)->comment("Thưởng NVKD: Tổng giá trị hợp đồng trước thuế của Hàng hóa  + Dịch vụ sửa chữa");
            $table->decimal('market_cost_extra', 16)->default(0)->comment("Thưởng NVKD phát sinh thêm");

            $table->decimal('discount_rate_before_vat_percent', 5)->default(0)->comment("% Còn lại sau đàm phán trước thuế");
            $table->decimal('discount_rate_before_vat', 16)->default(0)->comment("Còn lại sau đàm phán trước thuế");
            $table->decimal('discount_tndn_percent', 5)->default(0)->comment("% Thuế TNCN tạm tính");
            $table->decimal('tndn_vat', 16)->default(0)->comment("Thuế TNCN tạm tính");
            $table->decimal('discount_rate_after_vat', 16)->default(0)->comment("Còn lại sau đàm phán sau thuế");

            $table->decimal('tndn_percent', 5)->default(0)->comment("Thuế TNCN tạm tính");
            $table->decimal('delivery_tndn', 16)->default(0)->comment("Tiền vận chuyển chịu thuế TNDN");
            $table->decimal('delivery_after_vat', 16)->default(0)->comment("Tiền vận chuyển còn lại sau thuế");

            $table->decimal('total_contract_received', 16)->default(0)->comment("Tổng hợp đồng thu về");
            $table->decimal('commission_sale', 16)->default(0)->comment("Doanh số tính Thưởng năng suất");

            $table->decimal('cost_price', 16)->default(0)->comment("Giá vốn trước thuế");
            $table->decimal('cost_price_vat', 16)->default(0)->comment("Thuế VAT (trên giá vốn)");
            $table->decimal('cost_price_after_vat', 16)->default(0)->comment("Giá vốn sau thuế");

            $table->decimal('total_contract_execution_costs', 16)->default(0)->comment("Chi phí thực hiện HĐ dự kiến");
            $table->longText('contract_execution_costs')->nullable()->comment("Chi tiết các chi phí thực hiện hợp đồng, lưu dạng json");

            $table->decimal('gross_profit', 16)->default(0)->comment("Lợi nhuận gộp XĐKQKD");
            $table->decimal('contract_tndn', 16)->default(0)->comment("Thuế TNCN tạm tính (hợp đồng)");
            $table->decimal('gross_profit_final', 16)->default(0)->comment("Lãi sau thuế XĐKQKD");

            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });

        Schema::create('firm_support_accounting_departments', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('firm_support_accounting_id');
            $table->unsignedBigInteger('contractable_id');
            $table->string('contractable_type');
            $table->unsignedBigInteger('objectable_id');
            $table->string('objectable_type')->nullable();
            $table->string('objectable_name');
            $table->unsignedBigInteger('department_id')->nullable();
            $table->boolean('is_main')->default(true);
            $table->decimal('commission_sale', 16)->default(0)->comment('Doanh số tính Thưởng năng suất được ghi nhận');
            $table->decimal('commission_sale_percent', 5)->default(0)->comment('% Doanh số tính Thưởng năng suất được ghi nhận');

            $table->decimal('month_percent', 5)->default(0)->comment('% Thưởng năng suất theo tháng');
            $table->decimal('month_amount', 16)->default(0)->comment('Thưởng năng suất theo tháng');

            $table->decimal('month_employee_percent', 5)->default(0)->comment('% Thưởng năng suất theo tháng - nhân viên');
            $table->decimal('month_employee_amount', 16)->default(0)->comment('Thưởng năng suất theo tháng - nhân viên');

            $table->decimal('month_part_lead_percent', 5)->default(0)->comment('% Thưởng năng suất theo tháng - trường bộ phận');
            $table->decimal('month_part_lead_amount', 16)->default(0)->comment('Thưởng năng suất theo tháng - trường bộ phận');

            $table->decimal('month_department_deputy_percent', 5)->default(0)->comment('% Thưởng năng suất theo tháng - phó phòng');
            $table->decimal('month_department_deputy_amount', 16)->default(0)->comment('Thưởng năng suất theo tháng - phó phòng');

            $table->decimal('month_department_lead_percent', 5)->default(0)->comment('% Thưởng năng suất theo tháng - trưởng phòng');
            $table->decimal('month_department_lead_amount', 16)->default(0)->comment('Thưởng năng suất theo tháng - trưởng phòng');

            $table->decimal('after_commission_percent', 5)->default(0)->comment('% Thưởng năng suất theo quý');
            $table->decimal('after_settlement_amount', 16)->default(0)->comment('Thưởng năng suất theo quý');

            $table->decimal('after_settlement_employee_percent', 5)->default(0)->comment('% Thưởng năng suất theo quý - nhân viên');
            $table->decimal('after_settlement_employee_amount', 16)->default(0)->comment('Thưởng năng suất theo quý - nhân viên');

            $table->decimal('after_settlement_part_lead_percent', 5)->default(0)->comment('% Thưởng năng suất theo quý - trường bộ phận');
            $table->decimal('after_settlement_part_lead_amount', 16)->default(0)->comment('Thưởng năng suất theo quý - trường bộ phận');

            $table->decimal('after_settlement_department_deputy_percent', 5)->default(0)->comment('% Thưởng năng suất theo quý - phó phòng');
            $table->decimal('after_settlement_department_deputy_amount', 16)->default(0)->comment('Thưởng năng suất theo quý - phó phòng');

            $table->decimal('after_settlement_department_lead_percent', 5)->default(0)->comment('% Thưởng năng suất theo quý - trưởng phòng');
            $table->decimal('after_settlement_department_lead_amount', 16)->default(0)->comment('Thưởng năng suất theo quý - trưởng phòng');

            $table->decimal('diff', 16)->default(0)->comment('Phân chia tỷ lệ thưởng');

            $table->decimal('diff_employee_percent', 5)->default(0)->comment('% tỷ lệ thưởng Định mức đàm phán giá còn lại của hợp đồng - nhân viên');
            $table->decimal('diff_employee_amount', 16)->default(0)->comment('Thưởng Định mức đàm phán giá còn lại của hợp đồng - nhân viên');

            $table->decimal('diff_part_lead_percent', 5)->default(0)->comment('% tỷ lệ thưởng Định mức đàm phán giá còn lại của hợp đồng - trường bộ phận');
            $table->decimal('diff_part_lead_amount', 16)->default(0)->comment('Thưởng Định mức đàm phán giá còn lại của hợp đồng - trường bộ phận');

            $table->decimal('diff_department_deputy_percent', 5)->default(0)->comment('% tỷ lệ thưởng Định mức đàm phán giá còn lại của hợp đồng - phó phòng');
            $table->decimal('diff_department_deputy_amount', 16)->default(0)->comment('Thưởng Định mức đàm phán giá còn lại của hợp đồng - phó phòng');

            $table->decimal('diff_department_lead_percent', 5)->default(0)->comment('% tỷ lệ thưởng Định mức đàm phán giá còn lại của hợp đồng - trưởng phòng');
            $table->decimal('diff_department_lead_amount', 16)->default(0)->comment('Thưởng Định mức đàm phán giá còn lại của hợp đồng - trưởng phòng');

            $table->unsignedInteger('regulation_id')->comment('id của quy chế được áp dụng');
            $table->unsignedTinyInteger('month_type')->comment('1: Theo doanh số xuất hàng đã đặt cọc, 2: Theo thực thu đủ tiền');

            $table->decimal('risk_fund_percent', 5)->default(0)->comment('% Qũy phòng tạm tính');
            $table->decimal('risk_fund_amount', 16)->default(0)->comment('Qũy phòng tạm tính');
            $table->timestamps();
        });

        Schema::create('firm_support_accounting_department_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('firm_support_accounting_id');
            $table->unsignedBigInteger('firm_support_accounting_department_id');
            $table->unsignedBigInteger('contractable_id');
            $table->string('contractable_type');
            $table->unsignedSmallInteger('type')->default(1)->comment('1: theo quy chế, 2: đề xuất, 3: phê duyệt');
            $table->decimal('commission_sale_percent', 5)->default(0)->comment('% Doanh số tính Thưởng năng suất được ghi nhận');
            $table->decimal('month_percent', 5)->default(0)->comment('% Thưởng năng suất theo tháng');
            $table->decimal('after_commission_percent', 5)->default(0)->comment('% Thưởng năng suất theo quý');
            $table->decimal('diff_employee_percent', 5)->default(0)->comment('% tỷ lệ thưởng Định mức đàm phán giá còn lại của hợp đồng - nhân viên');
            $table->decimal('diff_part_lead_percent', 5)->default(0)->comment('% tỷ lệ thưởng Định mức đàm phán giá còn lại của hợp đồng - trường bộ phận');
            $table->decimal('diff_department_deputy_percent', 5)->default(0)->comment('% tỷ lệ thưởng Định mức đàm phán giá còn lại của hợp đồng - phó phòng');
            $table->decimal('diff_department_lead_percent', 5)->default(0)->comment('% tỷ lệ thưởng Định mức đàm phán giá còn lại của hợp đồng - trưởng phòng');
            $table->timestamps();
        });

        Schema::create('firm_support_accounting_employees', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('firm_support_accounting_id');
            $table->unsignedBigInteger('firm_support_accounting_department_id');
            $table->unsignedBigInteger('contractable_id');
            $table->string('contractable_type');
            $table->unsignedBigInteger('employee_id');
            $table->string('employee_name');
            $table->string('employee_code');
            $table->boolean('is_main')->default(false);
            $table->decimal('commission_sale_percent', 5)->default(0)->comment('% Doanh số tính Thưởng năng suất được ghi nhận');
            $table->decimal('commission_sale', 5)->default(0)->comment('Doanh số tính Thưởng năng suất được ghi nhận');
            $table->decimal('month_percent', 5)->default(0)->comment('% Thưởng năng suất theo tháng');
            $table->decimal('month_amount', 5)->default(0)->comment('Thưởng năng suất theo tháng');
            $table->decimal('after_commission_percent', 5)->default(0)->comment('% Thưởng năng suất theo quý');
            $table->decimal('after_commission_amount', 5)->default(0)->comment('Thưởng năng suất theo quý');
            $table->unsignedInteger('part_id')->nullable();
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
        Schema::dropIfExists('firm_support_accounting');
        Schema::dropIfExists('firm_support_accounting_departments');
        Schema::dropIfExists('firm_support_accounting_department_details');
        Schema::dropIfExists('firm_support_accounting_employees');
    }
}
