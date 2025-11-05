<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillIncomeReportV7 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_income_reports', function (Blueprint $table) {
            $table->float('sum_money', 16, 2)->default(0);
            $table->float('sum_money_exchange', 16, 2)->default(0);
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
            $table->dropColumn('sum_money');
            $table->dropColumn('sum_money_exchange');
        });
    }
}
