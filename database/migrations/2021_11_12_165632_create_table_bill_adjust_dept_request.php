<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableBillAdjustDeptRequest extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bill_adjust_dept_requests', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('bill_income_report_id')->nullable();
            $table->string('bill_income_report_code')->nullable();
            $table->string('code');
            $table->text('note');
            $table->integer('created_by');
            $table->integer('updated_by');
            $table->integer('status')->default(1);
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
        Schema::dropIfExists('bill_adjust_dept_requests');
    }
}
