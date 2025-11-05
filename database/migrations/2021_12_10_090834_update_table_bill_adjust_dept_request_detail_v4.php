<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillAdjustDeptRequestDetailV4 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_adjust_dept_request_details', function (Blueprint $table) {
            $table->dropColumn('customer_new_id');
            $table->dropColumn('customer_new_name');
            $table->dropColumn('contract_new_id');
            $table->dropColumn('contract_new_code');
            $table->dropColumn('contract_new_created_by');
            $table->dropColumn('money_new');
            $table->dropColumn('product_export_request_new_code');
            $table->dropColumn('product_export_request_new_id');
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
            $table->integer('customer_new_id');
            $table->string('customer_new_name');
            $table->integer('contract_new_id');
            $table->string('contract_new_code');
            $table->string('contract_new_created_by');
            $table->float('money_new');
            $table->string('product_export_request_new_code');
            $table->integer('product_export_request_new_id');
        });
    }
}
