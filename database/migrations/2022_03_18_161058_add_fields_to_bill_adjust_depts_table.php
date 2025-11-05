<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToBillAdjustDeptsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_adjust_depts', function (Blueprint $table) {
            $table->unsignedBigInteger('monthly_commission_accounting_request_id')->nullable()->after('bill_adjust_dept_request_code');
            $table->string('monthly_commission_accounting_request_code')->nullable()->after('monthly_commission_accounting_request_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bill_adjust_depts', function (Blueprint $table) {
            $table->dropColumn('monthly_commission_accounting_request_id');
            $table->dropColumn('monthly_commission_accounting_request_code');
        });
    }
}
