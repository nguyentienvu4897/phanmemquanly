<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProjectAnalysisTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('project_analysis', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code')->unique()->nullable();
            $table->unsignedBigInteger('project_quotation_id');
            $table->foreign('project_quotation_id')->references('id')->on('project_quotations');
            $table->string('pre_payment');
            $table->string('supplier_name')->nullable();
            $table->decimal('cpkh_percent', 5, 2)->default(0)->comment('% chi phí khách hàng -tab tổng hợp');
            $table->decimal('cpkh_cost', 16, 2)->default(0)->comment('chi phí khách hàng -tab tổng hợp');
            $table->decimal('cptc_percent', 5, 2)->default(0)->comment('% CPTC -tab tổng hợp');
            $table->decimal('cptc_cost', 16, 2)->default(0)->comment('CPTC -tab tổng hợp');
            $table->decimal('cpbqp_percent', 5, 2)->default(0)->comment('% CP BQP -tab tổng hợp');
            $table->decimal('cpbqp_cost', 16, 2)->default(0)->comment('CP BQP -tab tổng hợp');
            $table->decimal('cpbld_percent', 5, 2)->default(0)->comment('% CP BLĐ -tab tổng hợp');
            $table->decimal('cpbld_cost', 16, 2)->default(0)->comment('CP BLĐ -tab tổng hợp');
            $table->decimal('cp_khobac', 16, 2)->default(0)->comment('CP kho bạc -tab tổng hợp');
            $table->decimal('vat_extra_cost_percent', 5, 2)->default(0)->comment('% Tiền thuế -tab tổng hợp');

            $table->decimal('market_cost_rate', 5, 2)->default(0)->comment('% Thưởng NVKD');
            $table->decimal('market_cost_amount', 16, 2)->default(0)->comment('Thưởng NVKD');

            $table->decimal('cptt_tax', 5, 2)->default(0)->comment('% Thuế Thưởng NVKD');
            $table->decimal('tndn_tax', 5, 2)->default(0)->comment('% Thuế TNCN tạm tính');

            $table->decimal('revenue_calculate_percent', 5, 2)->default(0)->comment('% Tỷ lệ được tính doanh thu');
            $table->decimal('commission_get_percent', 5, 2)->default(0)->comment('% Thưởng năng suất');

            $table->decimal('diff_employee_percent', 5, 2)->default(0)->comment('% Chênh lệch nhân viên');
            $table->decimal('diff_employee_amount', 16, 2)->default(0)->comment('Chênh lệch nhân viên');
            $table->decimal('diff_part_lead_percent', 5, 2)->default(0)->comment('% Chênh lệch trưởng bộ phận');
            $table->decimal('diff_part_lead_amount', 16, 2)->default(0)->comment('Chênh lệch trưởng bộ phận');
            $table->decimal('diff_department_lead_percent', 5, 2)->default(0)->comment('% Chênh lệch trưởng phòng');
            $table->decimal('diff_department_lead_amount', 16, 2)->default(0)->comment('Chênh lệch trưởng phòng');

            $table->decimal('commission_employee_percent', 5, 2)->default(0)->comment('% Hoa hồng nhân viên');
            $table->decimal('commission_employee_amount', 16, 2)->default(0)->comment('Hoa hồng nhân viên');
            $table->decimal('commission_part_lead_percent', 5, 2)->default(0)->comment('% Hoa hồng trưởng bộ phận');
            $table->decimal('commission_part_lead_amount', 16, 2)->default(0)->comment('Hoa hồng trưởng bộ phận');
            $table->decimal('commission_department_lead_percent', 5, 2)->default(0)->comment('% Hoa hồng trưởng phòng');
            $table->decimal('commission_department_lead_amount', 16, 2)->default(0)->comment('Hoa hồng trưởng phòng');

            $table->decimal('expected_effect_percent', 5, 2)->default(0)->comment('% Hiệu quả HĐ mong muốn');

            $table->decimal('delivery_cost', 16, 2)->default(0)->comment('Chi phí vận chuyển');
            $table->decimal('loading_cost', 16, 2)->default(0)->comment('Chi phí bốc xếp');
            $table->decimal('install_cost', 16, 2)->default(0)->comment('Chi phí lắp đặt');
            $table->decimal('transfer_cost', 16, 2)->default(0)->comment('Chi phí chuyển giao');
            $table->decimal('money_transfer_cost', 16, 2)->default(0)->comment('Chuyển tiền');
            $table->decimal('stock_interest_cost', 16, 2)->default(0)->comment('Lãi vay tồn kho');
            $table->decimal('other_cost', 16, 2)->default(0)->comment('Chi phí khác');

            $table->decimal('interest_earnings', 16, 2)->default(0)->comment('Lãi phát sinh trong quá trình thực hiện HĐ');

            $table->decimal('project_department_commission', 5, 2)->default(0)->comment('% hoa hồng phòng ban');
            $table->decimal('project_company_percent', 5, 2)->default(0)->comment('% hoa hồng công ty');

            $table->dateTime('approved_time')->nullable();
            $table->smallInteger('status')->unsigned();
            $table->unsignedBigInteger('approver_id')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('approver_id')->references('id')->on('employees');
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
        Schema::dropIfExists('project_analysis');
    }
}
