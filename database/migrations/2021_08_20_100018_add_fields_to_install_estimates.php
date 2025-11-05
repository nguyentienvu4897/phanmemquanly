<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToInstallEstimates extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('install_estimates', function (Blueprint $table) {
            $table->integer('ground_design_time_amount')->nullable()->comment('Số buổi Phân tích, thiết kế');
			$table->decimal('ground_design_work', 9, 3)->nullable()->comment('Số công Phân tích, thiết kế');
			$table->integer('ground_design_employee_qty')->nullable()->comment('Số nhân sự Phân tích, thiết kế');
			$table->decimal('ground_design_moving_price', 16, 2)->nullable()->comment('Chi phí đi lại Phân tích, thiết kế');
			$table->decimal('total_ground_design_work_price', 16, 2)->nullable()->comment('Thành tiền công Phân tích, thiết kế');
			$table->date('ground_design_date')->nullable()->comment('Ngày dự kiếm bắt đầu Phân tích, thiết kế');
			$table->date('ground_design_complete_date')->nullable()->comment('Ngày dự kiến kết thúc Phân tích, thiết kế');
			$table->decimal('ground_design_stay_price', 16, 2)->nullable()->comment('Định mức hỗ trợ lưu trú Phân tích, thiết kế');
			$table->decimal('total_ground_design_stay_price', 16, 2)->nullable()->comment('Thành tiền hỗ trợ lưu trú Phân tích, thiết kế');
			$table->decimal('ground_design_living_price', 16, 2)->nullable()->comment('Định mức hỗ trợ sinh hoạt Phân tích, thiết kế');
			$table->decimal('total_ground_design_living_price', 16, 2)->nullable()->comment('Thành tiền hỗ trợ sinh hoạt Phân tích, thiết kế');
			$table->decimal('total_ground_design_price', 16, 2)->nullable()->comment('Tổng chi phí Phân tích, thiết kế');

			$table->integer('construction_supervision_time_amount')->nullable()->comment('Số buổi Giám sát thi công');
			$table->decimal('construction_supervision_work', 9, 3)->nullable()->comment('Số công Giám sát thi công');
			$table->integer('construction_supervision_employee_qty')->nullable()->comment('Số nhân sự Giám sát thi công');
			$table->decimal('construction_supervision_moving_price', 16, 2)->nullable()->comment('Chi phí đi lại Giám sát thi công');
			$table->decimal('total_construction_supervision_work_price', 16, 2)->nullable()->comment('Thành tiền công Giám sát thi công');
			$table->date('construction_supervision_date')->nullable()->comment('Ngày dự kiếm bắt đầu Giám sát thi công');
			$table->date('construction_supervision_complete_date')->nullable()->comment('Ngày dự kiến kết thúc Giám sát thi công');
			$table->decimal('construction_supervision_stay_price', 16, 2)->nullable()->comment('Định mức hỗ trợ lưu trú Giám sát thi công');
			$table->decimal('total_construction_supervision_stay_price', 16, 2)->nullable()->comment('Thành tiền hỗ trợ lưu trú Giám sát thi công');
			$table->decimal('construction_supervision_living_price', 16, 2)->nullable()->comment('Định mức hỗ trợ sinh hoạt Giám sát thi công');
			$table->decimal('total_construction_supervision_living_price', 16, 2)->nullable()->comment('Thành tiền hỗ trợ sinh hoạt Giám sát thi công');
			$table->decimal('total_construction_supervision_price', 16, 2)->nullable()->comment('Tổng chi phí Giám sát thi công');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('install_estimates', function (Blueprint $table) {
            $table->dropColumn('ground_design_time_amount');
			$table->dropColumn('ground_design_work');
			$table->dropColumn('ground_design_employee_qty');
			$table->dropColumn('ground_design_moving_price');
			$table->dropColumn('total_ground_design_work_price');
			$table->dropColumn('ground_design_date');
			$table->dropColumn('ground_design_complete_date');
			$table->dropColumn('ground_design_stay_price');
			$table->dropColumn('total_ground_design_stay_price');
			$table->dropColumn('ground_design_living_price');
			$table->dropColumn('total_ground_design_living_price');
			$table->dropColumn('total_ground_design_price');

			$table->dropColumn('construction_supervision_time_amount');
			$table->dropColumn('construction_supervision_work');
			$table->dropColumn('construction_supervision_employee_qty');
			$table->dropColumn('construction_supervision_moving_price');
			$table->dropColumn('total_construction_supervision_work_price');
			$table->dropColumn('construction_supervision_date');
			$table->dropColumn('construction_supervision_complete_date');
			$table->dropColumn('construction_supervision_stay_price');
			$table->dropColumn('total_construction_supervision_stay_price');
			$table->dropColumn('construction_supervision_living_price');
			$table->dropColumn('total_construction_supervision_living_price');
			$table->dropColumn('total_construction_supervision_price');
        });
    }
}
