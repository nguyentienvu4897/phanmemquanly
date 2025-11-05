<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillIncomeReportV2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_income_reports', function (Blueprint $table) {
            $table->dropColumn('customer_id');
            $table->renameColumn('dept_incurred', 'account_dept');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bill_income_reports', function (Blueprint $table) {
            $table->integer('customer_id');
            $table->renameColumn('account_dept', 'dept_incurred');
        });
    }
}
