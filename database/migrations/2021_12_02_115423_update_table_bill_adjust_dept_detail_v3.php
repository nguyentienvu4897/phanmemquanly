<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillAdjustDeptDetailV3 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_adjust_dept_details', function (Blueprint $table) {
            $table->integer('contract_id')->nullable()->change();
            $table->string('contract_code')->nullable()->change();
            $table->string('contract_created_by')->nullable()->change();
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
            $table->integer('contract_id')->change();
            $table->string('contract_code')->change();
            $table->string('contract_created_by')->change();
        });
    }
}
