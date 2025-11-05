<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableBillAdjustDeptRequestDetail extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bill_adjust_dept_request_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('bill_adjust_dept_request_id');
            $table->integer('customer_old_id');
            $table->string('customer_old_name');
            $table->integer('contract_old_id');
            $table->string('contract_old_code');
            $table->string('contract_old_created_by');
            $table->float('money_old', 16, 2);
            $table->integer('customer_new_id');
            $table->string('customer_new_name');
            $table->integer('contract_new_id');
            $table->string('contract_new_code');
            $table->string('contract_new_created_by');
            $table->float('money_new', 16, 2);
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
        Schema::dropIfExists('bill_adjust_dept_request_details');
    }
}
