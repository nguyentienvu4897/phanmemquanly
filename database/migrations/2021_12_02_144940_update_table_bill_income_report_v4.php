<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillIncomeReportV4 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_income_reports', function (Blueprint $table) {
            $table->integer('bank_id')->nullable();
            $table->string('account_number')->nullable();
            $table->string('bank_branch')->nullable();
            $table->integer('bank_branch_id')->nullable();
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
            $table->dropColumn('bank_id');
            $table->dropColumn('account_number');
            $table->dropColumn('bank_branch');
            $table->dropColumn('bank_branch_id');
        });
    }
}
