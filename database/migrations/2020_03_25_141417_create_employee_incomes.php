<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmployeeIncomes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('employee_incomes', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->date('start_date');
            $table->date('end_date');
            $table->integer('contract_type');
            $table->decimal('salary_coefficient');
            $table->decimal('regional_minimum');
            $table->decimal('base_salary');
            $table->decimal('advance_bonus');
            $table->decimal('fuel_allowance')->nullable();
            $table->decimal('phone_allowance')->nullable();
            $table->decimal('toxic_allowance')->nullable();
            $table->decimal('house_allowance')->nullable();
            $table->decimal('foreign_language_allowance')->nullable();
            $table->decimal('other_allowance')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->foreign('created_by')->references('id')->on('employees');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('updated_by')->references('id')->on('employees');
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
        Schema::dropIfExists('employee_incomes');
    }
}
