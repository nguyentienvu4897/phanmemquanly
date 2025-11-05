<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillIncomeReportDetailV4 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_income_report_details', function (Blueprint $table) {
            $table->float('money_adjusted', 16, 2)->nullable();
            $table->float('money_adjusted_exchange', 16, 2)->nullable();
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
            $table->dropColumn('money_adjusted');
            $table->dropColumn('money_adjusted_exchange');
        });
    }
}
