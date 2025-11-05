<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableIndentures extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('indentures', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code')->unique();
            $table->string('name')->unique();
            $table->date('loan_date')->comment('ngày vay');
            $table->integer('number_loan_date')->comment('số ngày vay');
            $table->date('due_date')->comment('ngày đáo hạn');
            $table->string('loan_account')->comment('tài khoản vay');
            $table->integer('customer_id')->comment('id khách hàng vay');
            $table->string('number_identify')->comment('số khế ước');
            $table->float('monthly_interest_rate', 12, 2)->comment('lãi suất tháng');
            $table->float('annual_interest_rate', 12, 2)->comment('lãi suất năm');
            $table->tinyInteger('status')->comment('0: khóa, 1: hoạt động')->default(1);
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
        Schema::dropIfExists('identures');
    }
}
