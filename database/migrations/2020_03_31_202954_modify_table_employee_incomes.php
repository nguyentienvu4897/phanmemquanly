<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyTableEmployeeIncomes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('employee_incomes', function (Blueprint $table) {
            $table->decimal('salary_coefficient', 5, 2)->change();
            $table->decimal('regional_minimum', 16, 4)->change();
            $table->decimal('base_salary', 16, 4)->change();
            $table->decimal('advance_bonus', 16, 4)->change();
            $table->decimal('fuel_allowance', 16, 4)->nullable()->change();
            $table->decimal('phone_allowance', 16, 4)->nullable()->change();
            $table->decimal('toxic_allowance', 16, 4)->nullable()->change();
            $table->decimal('house_allowance', 16, 4)->nullable()->change();
            $table->decimal('foreign_language_allowance', 16, 4)->nullable()->change();
            $table->decimal('other_allowance', 16, 4)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
