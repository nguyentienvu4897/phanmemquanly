<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDeclareDebtBeginningTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('declare_debt_beginning', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('account_id')->comment('ID tài khoản');
            $table->unsignedBigInteger('customer_id')->comment('ID khách hàng');
            $table->unsignedBigInteger('deptable_id')->comment('ID của hợp đồng đã có hoặc hợp đồng khai báo đầu kỳ');
            $table->string('deptable_type')->comment('Tên class của hợp đòng đã có hoặc hợp đồng đầu kỳ');
            $table->float('dept_value', 12, 2)->comment('Giá trị dư nợ hoặc dư có');
            $table->unsignedSmallInteger('type_dept')->comment('1 dư nợ, 2 dư có');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by');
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
        Schema::dropIfExists('declare_debt_beginning');
    }
}
