<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableCustomerDeptV4 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('customer_depts', function (Blueprint $table) {
            $table->integer('product_export_id')->nullable();
            $table->integer('deptable_id')->nullable();
            $table->string('deptable_type')->nullable();
            $table->renameColumn('kind_of_dept', 'type');
            $table->dropColumn('dept_have');
            $table->renameColumn('dept', 'dept_value');
            $table->integer('updated_by');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('customer_depts', function (Blueprint $table) {
            $table->dropColumn('product_export_id');
            $table->dropColumn('deptable_id');
            $table->dropColumn('deptable_type');
            $table->renameColumn('type', 'kind_of_dept');
            $table->float('dept_have', 12, 2);
            $table->renameColumn('dept_value', 'dept');
            $table->dropColumn('updated_by');
        });
    }
}
