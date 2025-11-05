<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSupportAccountingDepartmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('support_accounting_departments', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('support_accounting_id');
            $table->string('contractable_type');
            $table->unsignedBigInteger('contractable_id');
            $table->unsignedBigInteger('department_id');
            $table->string('department_name');
            $table->boolean('is_main')->default(false);

            $table->decimal('commission_sale_percent',5)->default(0)->comment('% Doanh số hoa hồng ghi nhận');
            $table->decimal('commission_sale',16)->default(0)->comment('Doanh số hoa hồng ghi nhận');
            $table->decimal('commission_get_percent',5)->default(0)->comment('% Thưởng năng suất');
            $table->decimal('commission_get',16)->default(0)->comment('Thưởng năng suất');

            $table->decimal('month_percent_regulation',5)->default(0)->comment('% Hoa hồng theo tháng được hưởng theo quy chế');
            $table->decimal('month_percent_request',5)->default(0)->comment('% Hoa hồng theo tháng được hưởng theo quy chế đề xuất');
            $table->decimal('month_percent_approved',5)->default(0)->comment('% Hoa hồng theo tháng được hưởng theo quy chế đc phê duyệt');

            $table->decimal('after_commission_percent_regulation',5)->default(0)->comment('% Hoa hồng sau quyết toán được hưởng theo quy chế');
            $table->decimal('after_commission_percent_request',5)->default(0)->comment('% Hoa hồng sau quyết toán được hưởng theo quy chế đề xuất');
            $table->decimal('after_commission_percent_approved',5)->default(0)->comment('% Hoa hồng sau quyết toán được hưởng theo quy chế đc phê duyệt');

            $table->decimal('month_employee_percent', 5)->default(0)->comment('% Hoa hồng nhân viên hưởng theo tháng');
            $table->decimal('month_part_lead_percent', 5)->default(0)->comment('% Hoa hồng trưởng bộ phân hưởng thoe tháng');
            $table->decimal('month_department_lead_percent', 5)->default(0)->comment('% Hoa hồng trưởng phòng hưởng thoe tháng');
            $table->decimal('month_employee_amount', 16)->default(0)->comment('Hoa hồng nhân viên theo tháng');
            $table->decimal('month_part_lead_amount', 16)->default(0)->comment('Hoa hồng trưởng bộ phân hưởng theo tháng');
            $table->decimal('month_department_lead_amount', 16)->default(0)->comment('Hoa hồngh lệch trưởng phòng hưởng theo tháng');

            $table->decimal('after_settlement_employee_percent', 5)->default(0)->comment('% Hoa hồng nhân viên hưởng sau quyết toán');
            $table->decimal('after_settlement_part_lead_percent', 5)->default(0)->comment('% Hoa hồng trưởng bộ phân hưởng sau quyết toán');
            $table->decimal('after_settlement_department_lead_percent', 5)->default(0)->comment('% Hoa hồng trưởng phòng hưởng sau quyết toán');
            $table->decimal('after_settlement_employee_amount', 16)->default(0)->comment('Hoa hồng nhân viên hưởng sau quyết toán');
            $table->decimal('after_settlement_part_lead_amount', 16)->default(0)->comment('Hoa hồng trưởng bộ phân hưởng sau quyết toán');
            $table->decimal('after_settlement_department_lead_amount', 16)->default(0)->comment('Hoa hồng lệch trưởng phòng hưởng sau quyết toán');

            $table->decimal('diff', 16)->default(0)->comment('Chênh lệch');
            $table->decimal('diff_employee_percent', 5)->default(0)->comment('% Chênh lệch nhân viên hưởng');
            $table->decimal('diff_part_lead_percent', 5)->default(0)->comment('% Chênh lệch trưởng bộ phân hưởng');
            $table->decimal('diff_department_lead_percent', 5)->default(0)->comment('% Chênh lệch trưởng phòng hưởng');
            $table->decimal('diff_employee_amount', 16)->default(0)->comment('Chênh lệch nhân viên hưởng');
            $table->decimal('diff_part_lead_amount', 16)->default(0)->comment('Chênh lệch trưởng bộ phân hưởng');
            $table->decimal('diff_department_lead_amount', 16)->default(0)->comment('Chênh lệch trưởng phòng hưởng');
            $table->timestamps();
        });

        Schema::create('support_accounting_employees', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('support_accounting_id');
            $table->unsignedBigInteger('support_accounting_department_id');
            $table->string('contractable_type');
            $table->unsignedBigInteger('contractable_id');
            $table->unsignedBigInteger('employee_id');
            $table->string('employee_name');
            $table->string('employee_code');
            $table->boolean('is_main')->default(false);
            $table->decimal('commission_sale_percent',5)->default(0)->comment('% doanh số hoa hồng ghi nhận');
            $table->decimal('commission_sale',16)->default(0)->comment('Doanh số hoa hồng ghi nhận');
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
        Schema::dropIfExists('support_accounting_departments');
        Schema::dropIfExists('support_accounting_employees');
    }
}
