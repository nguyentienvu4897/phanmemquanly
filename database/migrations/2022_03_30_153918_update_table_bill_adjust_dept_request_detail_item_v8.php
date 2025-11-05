<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillAdjustDeptRequestDetailItemV8 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_adjust_dept_request_detail_items', function (Blueprint $table) {
            $table->integer('is_begin')->default(0)->comment('là dư đầu kì');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bill_adjust_dept_request_detail_items', function (Blueprint $table) {
            $table->dropColumn('is_begin');
        });
    }
}
