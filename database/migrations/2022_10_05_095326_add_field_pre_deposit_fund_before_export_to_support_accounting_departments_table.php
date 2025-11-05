<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldPreDepositFundBeforeExportToSupportAccountingDepartmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('support_accounting_departments', function (Blueprint $table) {
            $table->decimal('pre_deposit_fund_before_export_percent', 5)->nullable()->default(0)->after('month_type');
            $table->decimal('pre_deposit_fund_before_export_amount', 16)->nullable()->default(0)->after('pre_deposit_fund_before_export_percent');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('support_accounting_departments', function (Blueprint $table) {
            $table->dropColumn('pre_deposit_fund_before_export_percent');
            $table->dropColumn('pre_deposit_fund_before_export_amount');
        });
    }
}
