<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableBillProfit extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bill_profits', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code');
            $table->integer('customer_id');
            $table->string('customer_code')->nullable();
            $table->string('customer_name')->nullable();
            $table->integer('employee_id');
            $table->string('employee_code')->nullable();
            $table->string('employee_name')->nullable();
            $table->date('date_accounting')->nullable();
            $table->integer('account_dept');
            $table->integer('account_has');
            $table->text('description')->nullable();
            $table->date('to_date');
            $table->float('interest_rate');
            $table->integer('created_by');
            $table->integer('updated_by');
            $table->integer('department_id')->nullable();
            $table->integer('company_id')->nullable();
            $table->integer('part_id')->nullable();
            $table->integer('status');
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
        Schema::dropIfExists('bill_profits');
    }
}
