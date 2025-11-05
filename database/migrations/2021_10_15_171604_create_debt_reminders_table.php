<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDebtRemindersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('debt_reminders', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code')->comment('Mã');
            $table->unsignedBigInteger('employee_id')->comment('ID của nhân viên');
            $table->unsignedBigInteger('customer_id')->comment('ID của khách hàng');
            $table->unsignedBigInteger('contract_id')->comment('ID của hợp đồng');
            $table->unsignedBigInteger('contract_process_payment_id')->comment('ID đợt thanh toán của hợp đồng');
            $table->unsignedBigInteger('product_export_id')->nullable()->comment('ID của phiếu xuất hàng');
            $table->unsignedBigInteger('bill_income_id')->nullable()->comment('ID của phiếu thu');
            $table->decimal('dept_value', 16)->default(0)->comment('Số tiền nhắc nhở thu');
            $table->unsignedSmallInteger('status')->comment('Trạng thái');
            $table->text('note')->nullable()->comment('Ghi chú');
            $table->unsignedBigInteger('company_id')->comment('ID của công ty');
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
        Schema::dropIfExists('debt_reminders');
    }
}
