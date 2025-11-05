<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWrSupportAccountingTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('wr_support_accounting', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('contractable_id');
            $table->string('contractable_type');
            $table->string('source_of_capital')->nullable();
            $table->decimal('minimum_effective_performance_of_contract', 5)->default(0);
            $table->decimal('actual_effective_performance_of_contract', 5)->default(0);
            $table->unsignedSmallInteger('status')->default(1)->comment('1: chờ duyệt, 2: đã duyệt');

            $table->decimal('price_total', 16)->default(0)->comment("Giá công ty công bố");
            $table->decimal('price_repair_total', 16)->default(0)->comment("Giá công bố Sửa chữa - bảo dưỡng");
            $table->decimal('price_repair_work', 16)->default(0)->comment("Giá công bố công");
            $table->decimal('price_repair_service', 16)->default(0)->comment("Giá công bố dịch vụ thuê ngoài");
            $table->decimal('price_repair_product', 16)->default(0)->comment("Giá công bố vật tư");
            $table->decimal('price_product', 16)->default(0)->comment("Giá công bố Hàng hóa");
            $table->decimal('price_other_cost', 16)->default(0)->comment("Giá công bố Chi phí");
            $table->decimal('price_delivery_cost', 16)->default(0)->comment("Giá công bố Vận chuyển");

            $table->decimal('extra_total', 16)->default(0)->comment("Tổng gửi giá");
            $table->decimal('extra_repair_total', 16)->default(0)->comment("Gửi giá Sửa chữa - bảo dưỡng");
            $table->decimal('extra_repair_work', 16)->default(0)->comment("Gửi giá công");
            $table->decimal('extra_repair_service', 16)->default(0)->comment("Gửi giá dịch vụ thuê ngoài");
            $table->decimal('extra_repair_product', 16)->default(0)->comment("Gửi giá vật tư");
            $table->decimal('extra_product', 16)->default(0)->comment("Gửi giá hàng hóa");
            $table->decimal('extra_other_cost', 16)->default(0)->comment("Gửi giá chi phí");
            $table->decimal('extra_delivery_cost', 16)->default(0)->comment("Gửi giá vận chuyển");

            $table->decimal('after_extra_total', 16)->default(0)->comment("sau tăng giá - tổng");
            $table->decimal('after_extra_repair_total', 16)->default(0)->comment("sau tăng giá - sửa chữa bảo dưỡng");
            $table->decimal('after_extra_repair_work', 16)->default(0)->comment("sau tăng giá - công");
            $table->decimal('after_extra_repair_service', 16)->default(0)->comment("sau tăng giá - dịch vụ");
            $table->decimal('after_extra_repair_product', 16)->default(0)->comment("sau tăng giá - vật tư");
            $table->decimal('after_extra_product', 16)->default(0)->comment("sau tăng giá - hàng hóa");
            $table->decimal('after_extra_other_cost', 16)->default(0)->comment("sau tăng giá - chi phí khác");
            $table->decimal('after_extra_delivery_cost', 16)->default(0)->comment("sau tăng giá - vận chuyển");

            $table->decimal('discount_repair_total', 16)->default(0)->comment("chiết khấu sau tăng giá - tổng");
            $table->decimal('discount_repair_work', 16)->default(0)->comment("chiết khấu sau tăng giá - công");
            $table->decimal('discount_repair_service', 16)->default(0)->comment("chiết khấu sau tăng giá - dịch vụ");
            $table->decimal('discount_repair_product', 16)->default(0)->comment("chiết khấu sau tăng giá - vật tư");

            $table->decimal('after_discount_total', 16)->default(0)->comment("sau chiết khấu - tổng");
            $table->decimal('after_discount_repair_total', 16)->default(0)->comment("sau chiết khấu - sửa chữa bảo dưỡng");
            $table->decimal('after_discount_repair_work', 16)->default(0)->comment("sau chiết khấu - công");
            $table->decimal('after_discount_repair_service', 16)->default(0)->comment("sau chiết khấu - dịch vụ");
            $table->decimal('after_discount_repair_product', 16)->default(0)->comment("sau chiết khấu - vật tư");
            $table->decimal('after_discount_product', 16)->default(0)->comment("sau chiết khấu - hàng hóa");
            $table->decimal('after_discount_other_cost', 16)->default(0)->comment("sau chiết khấu - chi phí khác");
            $table->decimal('after_discount_delivery_cost', 16)->default(0)->comment("sau chiết khấu - vận chuyển");

            $table->decimal('discount_on_contract_total', 16)->default(0)->comment("giảm giá trên hợp đồng - tổng");
            $table->decimal('discount_on_contract_repair', 16)->default(0)->comment("giảm giá trên hợp đồng - sửa chữa bảo dưỡng");
            $table->decimal('discount_on_contract_product', 16)->default(0)->comment("giảm giá trên hợp đồng - hàng hóa");
            $table->decimal('discount_on_contract_other_cost', 16)->default(0)->comment("giảm giá trên hợp đồng - chi phí khác");
            $table->decimal('discount_on_contract_delivery_cost', 16)->default(0)->comment("giảm giá trên hợp đồng - vận chuyển");

            $table->decimal('before_vat_total', 16)->default(0)->comment("Giá trị hợp đồng trước thuế");
            $table->decimal('before_vat_repair', 16)->default(0)->comment("Giá trị sửa chữa bảo dưỡng trước thuế");
            $table->decimal('before_vat_product', 16)->default(0)->comment("Giá trị hàng hóa trước thuế");
            $table->decimal('before_vat_other_cost', 16)->default(0)->comment("Giá trị chi phí trước thuế");
            $table->decimal('before_vat_delivery_cost', 16)->default(0)->comment("Giá trị vận chuyển trước thuế");

            $table->decimal('total_vat', 16)->default(0)->comment('Thuế VAT');
            $table->decimal('total_after_vat', 16)->default(0)->comment('Giá trị hợp đồng sau thuế');

            $table->decimal('discount_by_price_total', 16)->default(0)->comment("Chiết khấu hàng TP theo giá công bố");
            $table->decimal('discount_by_price_repair_total', 16)->default(0)->comment("Chiết khấu hàng TP theo giá công bố - Sửa chữa - bảo dưỡng");
            $table->decimal('discount_by_price_repair_work', 16)->default(0)->comment("Chiết khấu hàng TP theo giá công bố - Công");
            $table->decimal('discount_by_price_repair_service', 16)->default(0)->comment("Chiết khấu hàng TP theo giá công bố - dịch vụ");
            $table->decimal('discount_by_price_repair_product', 16)->default(0)->comment("Chiết khấu hàng TP theo giá công bố - vật tư");

            $table->decimal('after_discount_price_total', 16)->default(0)->comment("Giá công bố sau chiết khấu hàng TP - tổng");
            $table->decimal('after_discount_price_repair_total', 16)->default(0)->comment("Giá công bố sau chiết khấu hàng TP - Sửa chữa - bảo dưỡng");
            $table->decimal('after_discount_price_repair_work', 16)->default(0)->comment("Giá công bố sau chiết khấu hàng TP - Công");
            $table->decimal('after_discount_price_repair_service', 16)->default(0)->comment("Giá công bố sau chiết khấu hàng TP - dịch vụ");
            $table->decimal('after_discount_price_repair_product', 16)->default(0)->comment("Giá công bố sau chiết khấu hàng TP - vat tư");
            $table->decimal('after_discount_price_product', 16)->default(0)->comment("Giá công bố sau chiết khấu hàng TP - hàng hóa");
            $table->decimal('after_discount_price_other_cost', 16)->default(0)->comment("Giá công bố sau chiết khấu hàng TP - chi phí khác");
            $table->decimal('after_discount_price_delivery_cost', 16)->default(0)->comment("Giá công bố sau chiết khấu hàng TP - vận chuyển");

            $table->decimal('quota_discount_total', 16)->default(0)->comment("Định mức giảm giá sau chiết khấu hàng TP");
            $table->decimal('quota_discount_repair_total', 16)->default(0)->comment("Định mức giảm giá sau chiết khấu hàng TP - Sửa chữa - bảo dưỡng");
            $table->decimal('quota_discount_repair_work', 16)->default(0)->comment("Định mức giảm giá sau chiết khấu hàng TP - Công");
            $table->decimal('quota_discount_repair_service', 16)->default(0)->comment("Định mức giảm giá sau chiết khấu hàng TP - dịch vụ thuê ngoài");
            $table->decimal('quota_discount_repair_product', 16)->default(0)->comment("Định mức giảm giá sau chiết khấu hàng TP - vật tư");
            $table->decimal('quota_discount_product', 16)->default(0)->comment("Định mức giảm giá sau chiết khấu hàng TP - hàng hóa");
            $table->decimal('quota_discount_other_cost', 16)->default(0)->comment("Định mức giảm giá sau chiết khấu hàng TP - chi phí khác");
            $table->decimal('quota_discount_delivery_cost', 16)->default(0)->comment("Định mức giảm giá sau chiết khấu hàng TP - vận chuyển");

            $table->decimal('net_price_total', 16)->default(0)->comment("Tổng giá net thu về");
            $table->decimal('net_price_repair_total', 16)->default(0)->comment("Giá net - Sửa chữa - bảo dưỡng");
            $table->decimal('net_price_repair_work', 16)->default(0)->comment("Giá net - công");
            $table->decimal('net_price_repair_service', 16)->default(0)->comment("Giá net - dịch vụ");
            $table->decimal('net_price_repair_product', 16)->default(0)->comment("Giá net - vật tư");
            $table->decimal('net_price_product', 16)->default(0)->comment("Giá net - hàng hóa");
            $table->decimal('net_price_other_cost', 16)->default(0)->comment("Giá net - chi phí khác");

            $table->decimal('market_cost_percent',5)->default(0)->comment('% thưởng NVKD');
            $table->decimal('market_cost',16)->default(0)->comment('thưởng NVKD');
            $table->decimal('cost_for_market_cost', 16)->default(0)->comment("Chi phí thị trường: Tổng giá trị hợp đồng trước thuế của Hàng hóa  + Dịch vụ sửa chữa");

            $table->decimal('remaining_quota',16)->default(0)->comment('Định mức giảm giá còn lại');
            $table->decimal('discount_rate_before_vat',16)->default(0)->comment('Định mức giảm giá còn lại');
            $table->decimal('discount_rate_after_vat',16)->default(0)->comment('Định mức giảm giá sau vat');


            $table->decimal('contract_performance_bonus_before_vat',16)->default(0)->comment('Thưởng thực hiện hợp đồng trước thuế');
            $table->decimal('personal_income_tax',16)->default(0)->comment('Thuế TNCN tạm tính');
            $table->decimal('contract_performance_bonus_after_vat',16)->default(0)->comment('Thưởng thực hiện hợp đồng sau thuế');

            $table->decimal('business_expense',16)->default(0)->comment('Chi phí phát sinh thực hiện hợp đồng');
            $table->decimal('contingency_expense_percent',16)->default(0)->comment('% Chi phí dự phòng');
            $table->decimal('contingency_expense',16)->default(0)->comment('Chi phí dự phòng');
            $table->decimal('total_contract_received',16)->default(0)->comment('Tổng hợp đồng thu về');
            $table->decimal('commission_sale',16)->default(0)->comment('Doanh số tính thưởng năng suất');

            $table->decimal('contract_tndn', 16)->default(0)->comment("Thuế TNDN");
            $table->decimal('tndn_percent_config', 5)->default(0)->comment("Thuế TNDN");


            $table->decimal('cost_price', 16)->default(0)->comment("Giá vốn trước thuế");
            $table->decimal('cost_price_vat', 16)->default(0)->comment("Thuế VAT (trên giá vốn)");
            $table->decimal('cost_price_after_vat', 16)->default(0)->comment("Giá vốn sau thuế");

            $table->decimal('total_contract_execution_costs', 16)->default(0)->comment("Chi phí thực hiện HĐ dự kiến");
            $table->longText('contract_execution_costs')->nullable()->comment("Chi tiết các chi phí thực hiện hợp đồng, lưu dạng json");

            $table->decimal('gross_profit', 16)->default(0)->comment("Lợi nhuận gộp XĐKQKD");
            $table->decimal('gross_profit_final', 16)->default(0)->comment("Lãi sau thuế XĐKQKD");

            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });

        Schema::create('wr_support_accounting_departments', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('wr_support_accounting_id');
            $table->unsignedBigInteger('contractable_id');
            $table->string('contractable_type');
            $table->unsignedBigInteger('objectable_id');
            $table->string('objectable_type')->nullable();
            $table->string('objectable_name');
            $table->unsignedBigInteger('department_id')->nullable();
            $table->boolean('is_main')->default(true);
            $table->decimal('commission_sale', 16)->default(0)->comment('Doanh số tính hoa hồng được ghi nhận');
            $table->decimal('commission_sale_percent', 5)->default(0)->comment('% Doanh số tính hoa hồng được ghi nhận');

            $table->decimal('month_percent', 5)->default(0)->comment('% Hoa hồng được hưởng theo tháng');
            $table->decimal('month_amount', 16)->default(0)->comment('Hoa hồng được hưởng theo tháng');

            $table->decimal('month_employee_percent', 5)->default(0)->comment('% Hoa hồng được hưởng theo tháng - nhân viên');
            $table->decimal('month_employee_amount', 16)->default(0)->comment('Hoa hồng được hưởng theo tháng - nhân viên');

            $table->decimal('month_part_lead_percent', 5)->default(0)->comment('% Hoa hồng được hưởng theo tháng - trường bộ phận');
            $table->decimal('month_part_lead_amount', 16)->default(0)->comment('Hoa hồng được hưởng theo tháng - trường bộ phận');

            $table->decimal('month_department_deputy_percent', 5)->default(0)->comment('% Hoa hồng được hưởng theo tháng - phó phòng');
            $table->decimal('month_department_deputy_amount', 16)->default(0)->comment('Hoa hồng được hưởng theo tháng - phó phòng');

            $table->decimal('month_department_lead_percent', 5)->default(0)->comment('% Hoa hồng được hưởng theo tháng - trưởng phòng');
            $table->decimal('month_department_lead_amount', 16)->default(0)->comment('Hoa hồng được hưởng theo tháng - trưởng phòng');

            $table->decimal('after_commission_percent', 5)->default(0)->comment('% Hoa hồng được hưởng theo quý');
            $table->decimal('after_settlement_amount', 16)->default(0)->comment('Hoa hồng được hưởng theo quý');

            $table->decimal('after_settlement_employee_percent', 5)->default(0)->comment('% Hoa hồng được hưởng theo quý - nhân viên');
            $table->decimal('after_settlement_employee_amount', 16)->default(0)->comment('Hoa hồng được hưởng theo quý - nhân viên');

            $table->decimal('after_settlement_part_lead_percent', 5)->default(0)->comment('% Hoa hồng được hưởng theo quý - trường bộ phận');
            $table->decimal('after_settlement_part_lead_amount', 16)->default(0)->comment('Hoa hồng được hưởng theo quý - trường bộ phận');

            $table->decimal('after_settlement_department_deputy_percent', 5)->default(0)->comment('% Hoa hồng được hưởng theo quý - phó phòng');
            $table->decimal('after_settlement_department_deputy_amount', 16)->default(0)->comment('Hoa hồng được hưởng theo quý - phó phòng');

            $table->decimal('after_settlement_department_lead_percent', 5)->default(0)->comment('% Hoa hồng được hưởng theo quý - trưởng phòng');
            $table->decimal('after_settlement_department_lead_amount', 16)->default(0)->comment('Hoa hồng được hưởng theo quý - trưởng phòng');

            $table->decimal('diff', 16)->default(0)->comment('Phân chia tỷ lệ thưởng');

            $table->decimal('diff_employee_percent', 5)->default(0)->comment('% tỷ lệ thưởng định mức giảm giá còn lại của hợp đồng - nhân viên');
            $table->decimal('diff_employee_amount', 16)->default(0)->comment('Thưởng định mức giảm giá còn lại của hợp đồng - nhân viên');

            $table->decimal('diff_part_lead_percent', 5)->default(0)->comment('% tỷ lệ thưởng định mức giảm giá còn lại của hợp đồng - trường bộ phận');
            $table->decimal('diff_part_lead_amount', 16)->default(0)->comment('Thưởng định mức giảm giá còn lại của hợp đồng - trường bộ phận');

            $table->decimal('diff_department_deputy_percent', 5)->default(0)->comment('% tỷ lệ thưởng định mức giảm giá còn lại của hợp đồng - phó phòng');
            $table->decimal('diff_department_deputy_amount', 16)->default(0)->comment('Thưởng định mức giảm giá còn lại của hợp đồng - phó phòng');

            $table->decimal('diff_department_lead_percent', 5)->default(0)->comment('% tỷ lệ thưởng định mức giảm giá còn lại của hợp đồng - trưởng phòng');
            $table->decimal('diff_department_lead_amount', 16)->default(0)->comment('Thưởng định mức giảm giá còn lại của hợp đồng - trưởng phòng');

            $table->unsignedInteger('regulation_id')->comment('id của quy chế được áp dụng');
            $table->unsignedTinyInteger('month_type')->comment('1: Theo doanh số xuất hàng đã đặt cọc, 2: Theo thực thu đủ tiền');

            $table->decimal('risk_fund_percent', 5)->default(0)->comment('% Qũy phòng tạm tính');
            $table->decimal('risk_fund_amount', 16)->default(0)->comment('Qũy phòng tạm tính');
            $table->timestamps();
        });

        Schema::create('wr_support_accounting_department_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('wr_support_accounting_id');
            $table->unsignedBigInteger('wr_support_accounting_department_id');
            $table->unsignedBigInteger('contractable_id');
            $table->string('contractable_type');
            $table->unsignedSmallInteger('type')->default(1)->comment('1: theo quy chế, 2: đề xuất, 3: phê duyệt');
            $table->decimal('commission_sale_percent', 5)->default(0)->comment('% Doanh số tính hoa hồng được ghi nhận');
            $table->decimal('month_percent', 5)->default(0)->comment('% Hoa hồng được hưởng theo tháng');
            $table->decimal('after_commission_percent', 5)->default(0)->comment('% Hoa hồng được hưởng theo quý');
            $table->decimal('diff_employee_percent', 5)->default(0)->comment('% tỷ lệ thưởng định mức giảm giá còn lại của hợp đồng - nhân viên');
            $table->decimal('diff_part_lead_percent', 5)->default(0)->comment('% tỷ lệ thưởng định mức giảm giá còn lại của hợp đồng - trường bộ phận');
            $table->decimal('diff_department_deputy_percent', 5)->default(0)->comment('% tỷ lệ thưởng định mức giảm giá còn lại của hợp đồng - phó phòng');
            $table->decimal('diff_department_lead_percent', 5)->default(0)->comment('% tỷ lệ thưởng định mức giảm giá còn lại của hợp đồng - trưởng phòng');
            $table->timestamps();
        });

        Schema::create('wr_support_accounting_employees', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('wr_support_accounting_id');
            $table->unsignedBigInteger('wr_support_accounting_department_id');
            $table->unsignedBigInteger('contractable_id');
            $table->string('contractable_type');
            $table->unsignedBigInteger('employee_id');
            $table->string('employee_name');
            $table->string('employee_code');
            $table->boolean('is_main')->default(false);
            $table->decimal('commission_sale_percent', 5)->default(0)->comment('% Doanh số tính hoa hồng được ghi nhận');
            $table->decimal('commission_sale', 5)->default(0)->comment('Doanh số tính hoa hồng được ghi nhận');
            $table->decimal('month_percent', 5)->default(0)->comment('% Hoa hồng được hưởng theo tháng');
            $table->decimal('month_amount', 5)->default(0)->comment('Hoa hồng được hưởng theo tháng');
            $table->decimal('after_commission_percent', 5)->default(0)->comment('% Hoa hồng được hưởng theo quý');
            $table->decimal('after_commission_amount', 5)->default(0)->comment('Hoa hồng được hưởng theo quý');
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
        Schema::dropIfExists('wr_support_accounting');
        Schema::dropIfExists('wr_support_accounting_departments');
        Schema::dropIfExists('wr_support_accounting_department_details');
        Schema::dropIfExists('wr_support_accounting_employees');
    }
}
