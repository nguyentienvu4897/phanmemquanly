<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableCustomerDeptV3 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('customer_depts', function (Blueprint $table) {
            $table->string('code')->comment('mã phiếu khai báo công nợ');
            $table->integer('created_by')->comment('người tạo');
            $table->tinyInteger('kind_of_dept')->comment('1: dư nợ, 2: dư có');
            $table->float('dept_have', 12, 2)->comment('dư có')->nullable();
            $table->float('dept', 12, 2)->nullable()->change();
            $table->dropColumn('due_dept');
            $table->dropColumn('overdue_dept');
            $table->dropUnique('customer_depts_customer_id_unique');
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
            $table->dropColumn('code');
            $table->dropColumn('created_by');
            $table->dropColumn('kind_of_dept');
            $table->dropColumn('dept_have');
            $table->float('dept', 12, 2)->comment('dư nợ');
            $table->float('due_dept', 12, 2)->nullable();
            $table->float('overdue_dept', 12, 2)->nullable();
            $table->integer('customer_id')->unique()->change();
        });
    }
}
