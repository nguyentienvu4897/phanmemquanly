<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableBillIncome extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bill_incomes', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code');
            $table->integer('bill_income_request_id')->comment('phieu de nghi thu');
            $table->date('date_accounting')->nullable();
            $table->integer('dept_incurred')->nullable()->comment('phát sinh nợ');
            $table->integer('has_incurred')->nullable()->comment('phát sinh có');
            $table->integer('created_by');
            $table->integer('updated_by');
            $table->tinyInteger('status')->default(1);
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
        Schema::dropIfExists('bill_incomes');
    }
}
