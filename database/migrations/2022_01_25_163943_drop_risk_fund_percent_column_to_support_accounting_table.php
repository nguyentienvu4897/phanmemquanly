<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropRiskFundPercentColumnToSupportAccountingTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('support_accounting', function (Blueprint $table) {
            $table->dropColumn('risk_fund_percent');
            $table->dropColumn('risk_fund_amount');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('support_accounting', function (Blueprint $table) {
            $table->decimal('risk_fund_percent', 16)->default(0)->comment("Qũy thưởng cuối năm");
            $table->decimal('risk_fund_amount', 16)->default(0)->comment("Qũy thưởng cuối năm");
        });
    }
}
