<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillAdjustDeptRequestDetailV2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_adjust_dept_request_details', function (Blueprint $table) {
            $table->integer('product_export_request_old_id')->nullable();
            $table->string('product_export_request_old_code')->nullable();
            $table->integer('product_export_request_new_id')->nullable();
            $table->integer('product_export_request_new_code')->nullable();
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
            $table->dropColumn('product_export_request_old_id');
            $table->dropColumn('product_export_request_old_code');
            $table->dropColumn('product_export_request_new_id');
            $table->dropColumn('product_export_request_new_code');
        });
    }
}
