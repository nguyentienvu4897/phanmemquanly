<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillAdjustDeptDetailV17 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_adjust_dept_details', function (Blueprint $table) {
            $table->bigInteger('objectable_id')->comment('id khach hàng, ncc, nhân viên');
            $table->string('objectable_type')->comment('loại đối tượng');
            $table->string('objectable_code')->comment('Mã đối tượng');
            $table->string('objectable_name')->comment('Tên đối tượng');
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
            $table->dropColumn('objectable_id');
            $table->dropColumn('objectable_type');
            $table->dropColumn('objectable_code');
            $table->dropColumn('objectable_name');
        });
    }
}
