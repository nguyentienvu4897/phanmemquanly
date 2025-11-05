<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillAdjustDeptDetailV18 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_adjust_dept_details', function (Blueprint $table) {
            $table->bigInteger('objectable_id')->nullable()->change();
            $table->string('objectable_type')->nullable()->change();
            $table->string('objectable_code')->nullable()->change();
            $table->string('objectable_name')->nullable()->change();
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
            $table->bigInteger('objectable_id')->change();
            $table->string('objectable_type')->change();
            $table->string('objectable_code')->change();
            $table->string('objectable_name')->change();
        });
    }
}
