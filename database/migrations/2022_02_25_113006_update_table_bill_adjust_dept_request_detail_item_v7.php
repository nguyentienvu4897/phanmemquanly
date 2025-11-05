<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillAdjustDeptRequestDetailItemV7 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_adjust_dept_request_detail_items', function (Blueprint $table) {
            $table->string('exportable_type')->nullable();
            $table->renameColumn('product_export_request_new_id', 'exportable_id');
            $table->renameColumn('product_export_request_new_code', 'exportable_code');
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
            $table->dropColumn('exportable_type');
            $table->renameColumn('exportable_id', 'product_export_request_new_id');
            $table->renameColumn('exportable_code', 'product_export_request_new_code');
        });
    }
}
