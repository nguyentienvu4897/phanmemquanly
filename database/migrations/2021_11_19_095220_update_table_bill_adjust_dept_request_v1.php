<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillAdjustDeptRequestV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_adjust_dept_requests', function (Blueprint $table) {
            $table->integer('company_id')->nullable()->change();
            $table->integer('department_id')->nullable()->change();
            $table->integer('part_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bill_adjust_dept_requests', function (Blueprint $table) {
            $table->integer('company_id')->change();
            $table->integer('department_id')->change();
            $table->integer('part_id')->change();
        });
    }
}
