<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillAdjustDeptRequestDetail extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_adjust_dept_request_details', function (Blueprint $table) {
            $table->integer('contract_old_id')->nullable()->change();
            $table->string('contract_old_code')->nullable()->change();
            $table->string('contract_old_created_by')->nullable()->change();
            $table->integer('contract_new_id')->nullable()->change();
            $table->string('contract_new_code')->nullable()->change();
            $table->string('contract_new_created_by')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bill_adjust_dept_request_details', function (Blueprint $table) {
            $table->integer('contract_old_id')->change();
            $table->string('contract_old_code')->change();
            $table->string('contract_old_created_by')->change();
            $table->integer('contract_new_id')->change();
            $table->string('contract_new_code')->change();
            $table->string('contract_new_created_by')->change();
        });
    }
}
