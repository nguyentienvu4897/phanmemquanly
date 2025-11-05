<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableBillIncomeReports extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bill_income_reports', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code');
            $table->integer('customer_id');
            $table->integer('type')->comment('loại thu');
            $table->text('reason')->comment('lý do nộp');
            $table->integer('dept_incurred')->comment('phát sinh nợ');
            $table->text('note')->comment('diễn giải')->nullable();
            $table->integer('created_by');
            $table->integer('updated_by');
            $table->date('date_accounting')->comment('ngày hạch toán');
            $table->integer('type_money_id')->comment('loại iền');
            $table->string('exchange_rate')->comment('tỷ giá');
            $table->tinyInteger('status')->comment('1: đang tạo, 2: đã tạo')->default(1);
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
        Schema::dropIfExists('bill_income_reports');
    }
}
