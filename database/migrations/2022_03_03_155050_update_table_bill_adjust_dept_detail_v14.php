<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillAdjustDeptDetailV14 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_adjust_dept_details', function (Blueprint $table) {
            $table->integer('work_id')->nullable();
            $table->integer('cost_debt_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bill_adjust_dept_details', function (Blueprint $table) {
            $table->dropColumn('work_id');
            $table->dropColumn('cost_debt_id');
        });
    }
}
