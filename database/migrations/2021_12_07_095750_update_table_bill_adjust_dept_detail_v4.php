<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillAdjustDeptDetailV4 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_adjust_dept_details', function (Blueprint $table) {
            $table->float('money_value_dept',16, 2)->nullable();
            $table->float('money_value_dept_exchange',16, 2)->nullable();
            $table->float('money_value_has', 16, 2)->nullable();
            $table->float('money_value_has_exchange', 16, 2)->nullable();
            $table->dropColumn('money_value');
            $table->dropColumn('money_value_exchange');
            $table->dropColumn('type');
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
            $table->dropColumn('money_value_dept');
            $table->dropColumn('money_value_dept_exchange');
            $table->dropColumn('money_value_has');
            $table->dropColumn('money_value_has_exchange');
            $table->float('money_value', 16, 2);
            $table->float('money_value_exchange', 16, 2);
            $table->integer('type');
        });
    }
}
