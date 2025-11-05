<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableBillAdjustDeptDetail extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bill_adjust_dept_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('bill_adjust_dept_id');
            $table->integer('account_id');
            $table->integer('customer_id');
            $table->string('customer_code')->nullable();
            $table->string('customer_name')->nullable();
            $table->float('money_value')->default(0);
            $table->string('note')->nullable();
            $table->integer('contract_id');
            $table->string('contract_code');
            $table->string('contract_created_by');
            $table->integer('group_record')->comment('nhóm bản ghi - 2 bản ghi thành 1 cặp');
            $table->integer('type')->comment('1: từ, 2: đến');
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
        Schema::dropIfExists('bill_adjust_dept_details');
    }
}
