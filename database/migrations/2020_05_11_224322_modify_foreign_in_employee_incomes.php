<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyForeignInEmployeeIncomes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('employee_incomes', function (Blueprint $table) {
            $table->dropForeign(['employee_info_id']);
            $table->foreign('employee_info_id')->references('id')->on('employee_infos');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('employee_incomes', function (Blueprint $table) {
            $table->dropForeign(['employee_info_id']);
        });
    }
}
