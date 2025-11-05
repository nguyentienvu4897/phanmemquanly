<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSupportAccountingDepartmentDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('support_accounting_department_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('support_accounting_id');
            $table->unsignedBigInteger('support_accounting_department_id');
            $table->string('contractable_type');
            $table->unsignedBigInteger('contractable_id');
            $table->unsignedSmallInteger('type')->default(1)->comment('1: theo quy chế, 2: đề xuất, 3: phê duyệt');
            $table->decimal('commission_sale_percent',5)->default(0)->comment('% doanh số hoa hồng ghi nhận');
            $table->decimal('month_percent',5)->default(0)->comment('% hưởng hoa thồng theo tháng');
            $table->decimal('after_commission_percent',5)->default(0)->comment('% hưởng hoa thồng theo quý');
            $table->decimal('diff_employee_percent',5)->default(0)->comment('% chênh lệch nhân viên');
            $table->decimal('diff_part_lead_percent',5)->default(0)->comment('% chênh lệch trưởng bộ phận');
            $table->decimal('diff_department_lead_percent',5)->default(0)->comment('% chênh lệch trưởng phòng');
            $table->timestamps();
        });

        Schema::table('support_accounting_departments', function (Blueprint $table) {
            $table->dropColumn('month_percent_regulation');
            $table->dropColumn('month_percent_request');
            $table->renameColumn('month_percent_approved', 'month_percent');

            $table->dropColumn('after_commission_percent_regulation');
            $table->dropColumn('after_commission_percent_request');
            $table->renameColumn('after_commission_percent_approved', 'after_commission_percent');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('support_accounting_department_details');

        Schema::table('support_accounting_departments', function (Blueprint $table) {
            $table->decimal('month_percent_regulation',5)->default(0)->comment('% Hoa hồng theo tháng được hưởng theo quy chế');
            $table->decimal('month_percent_request',5)->default(0)->comment('% Hoa hồng theo tháng được hưởng theo quy chế đề xuất');
            $table->renameColumn('month_percent', 'month_percent_approved');

            $table->decimal('after_commission_percent_regulation',5)->default(0)->comment('% Hoa hồng sau quyết toán được hưởng theo quy chế');
            $table->decimal('after_commission_percent_request',5)->default(0)->comment('% Hoa hồng sau quyết toán được hưởng theo quy chế đề xuất');
            $table->renameColumn('after_commission_percent', 'after_commission_percent_approved');
        });
    }
}
