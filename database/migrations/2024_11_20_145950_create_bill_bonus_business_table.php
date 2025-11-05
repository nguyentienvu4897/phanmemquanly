<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBillBonusBusinessTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bill_bonus_business', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code'); // Mã
            $table->tinyInteger('type')->nullable(); // Loại
            $table->bigInteger('accounting_obj_id')->nullable(); // Đối tượng kế toán (ID)
            $table->string('accounting_obj_name')->nullable(); // Tên đối tượng kế toán
            $table->date('date_to')->nullable(); // Đến ngày
            $table->date('accounting_date')->nullable(); // Ngày kế toán
            $table->float('month_percent', 16, 2)->nullable(); // Tỷ lệ % tháng
            $table->float('quarterly_percent', 5, 2)->nullable(); // Tỷ lệ % quý
            $table->bigInteger('month_work_id')->nullable(); // ID công việc tháng
            $table->bigInteger('quarterly_work_id')->nullable(); // ID công việc quý
            $table->string('debt_account')->nullable(); // Tài khoản nợ
            $table->string('has_account')->nullable(); // Tài khoản có
            $table->bigInteger('cost_debt')->nullable(); // Chi phí nợ
            $table->decimal('total_bonus', 16, 2)->nullable(); // Tổng tiền thưởng
            $table->tinyInteger('status')->nullable(); // Trạng thái (mặc định là 1)
            $table->text('note')->nullable(); // Ghi chú
            $table->bigInteger('company_id')->nullable();
            $table->bigInteger('department_id')->nullable();
            $table->bigInteger('part_id')->nullable();
            $table->bigInteger('created_by')->nullable();
            $table->bigInteger('updated_by')->nullable();
            $table->bigInteger('employee_id')->nullable();
            $table->bigInteger('department_settlement_id')->nullable();
            $table->string('accounting_obj_type')->nullable();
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
        Schema::dropIfExists('bill_bonus_business');
    }
}
