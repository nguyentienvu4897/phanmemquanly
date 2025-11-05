<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillAdjustDeptRequestDetailItemV6 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_adjust_dept_request_detail_items', function (Blueprint $table) {
            $table->integer('contractable_id')->nullable();
            $table->string('contractable_type')->nullable();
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
            $table->dropColumn('contractable_id');
            $table->dropColumn('contractable_type');
        });
    }
}
