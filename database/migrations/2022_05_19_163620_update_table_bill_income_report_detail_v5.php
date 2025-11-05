<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillIncomeReportDetailV5 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_income_report_details', function (Blueprint $table) {
            $table->bigInteger('export_requestable_id')->nullable();
            $table->string('export_requestable_type')->nullable();
            $table->string('export_requestable_code')->nullable();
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
            $table->dropColumn('export_requestable_id');
            $table->dropColumn('export_requestable_type');
            $table->dropColumn('export_requestable_code');
        });
    }
}
