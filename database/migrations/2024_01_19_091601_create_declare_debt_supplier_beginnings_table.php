<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDeclareDebtSupplierBeginningsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('declare_debt_supplier_beginnings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code')->nullable();
            $table->bigInteger('account_id')->nullable()->comment('ID tài khoản');
            $table->bigInteger('supplier_id')->nullable()->comment('Nhà cung cấp');
            $table->bigInteger('customer_id')->nullable()->comment('ID khách hàng');
            $table->bigInteger('deptable_id')->nullable()->comment('ID của hợp đồng đã có hoặc hợp đồng khai báo đầu kỳ');
            $table->string('deptable_type')->nullable()->comment('Tên class của hợp đòng đã có hoặc hợp đồng đầu kỳ');
            $table->float('dept_value', 12, 2)->nullable()->comment('Giá trị dư nợ hoặc dư có');
            $table->smallInteger('type_dept')->nullable()->comment('1 dư nợ, 2 dư có');
            $table->date('debt_calculation_date')->nullable();
            $table->bigInteger('company_id')->nullable();
            $table->bigInteger('department_id')->nullable();
            $table->bigInteger('part_id')->nullable();
            $table->bigInteger('created_by');
            $table->bigInteger('updated_by');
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
        Schema::dropIfExists('declare_debt_supplier_beginnings');
    }
}
