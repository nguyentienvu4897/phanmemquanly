<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillIncomeReportDetailV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_income_report_details', function (Blueprint $table) {
            $table->renameColumn('has_incurred', 'account_has');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bill_income_report_details', function (Blueprint $table) {
            $table->renameColumn('account_has', 'has_incurred');
        });
    }
}
