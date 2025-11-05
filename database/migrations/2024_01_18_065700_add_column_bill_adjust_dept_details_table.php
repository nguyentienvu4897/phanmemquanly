<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnBillAdjustDeptDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_adjust_dept_details', function (Blueprint $table) {
            $table->bigInteger('firm_warranty_confirm_id')->nullable();
            $table->string('firm_warranty_confirm_code')->nullable();
            $table->string('inventory_discrepancy_handling_import_code')->nullable();
            $table->bigInteger('inventory_discrepancy_handling_import_id')->nullable();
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
            $table->dropColumn('firm_warranty_confirm_id');
            $table->dropColumn('firm_warranty_confirm_code');
            $table->dropColumn('inventory_discrepancy_handling_import_code');
            $table->dropColumn('inventory_discrepancy_handling_import_id');
        });
    }
}
