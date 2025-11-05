<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldDateAccountingToSettlementContractsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('settlement_contracts', function (Blueprint $table) {
            $table->date('date_accounting')->nullable()->after('valid_approver_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('settlement_contracts', function (Blueprint $table) {
            $table->dropColumn('date_accounting');
        });
    }
}
