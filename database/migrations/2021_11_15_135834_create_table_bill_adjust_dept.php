<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableBillAdjustDept extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bill_adjust_depts', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code');
            $table->integer('bill_adjust_dept_request_id')->nullable();
            $table->string('bill_adjust_dept_request_code')->nullable();
            $table->text('note');
            $table->integer('status');
            $table->integer('type_money_id');
            $table->float('exchange_rate', 16, 2);
            $table->integer('created_by');
            $table->integer('updated_by');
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
        Schema::dropIfExists('bill_adjust_depts');
    }
}
