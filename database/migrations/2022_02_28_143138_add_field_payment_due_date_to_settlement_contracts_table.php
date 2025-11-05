<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldPaymentDueDateToSettlementContractsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('settlement_contracts', function (Blueprint $table) {
            $table->date('payment_due_date')->after('handover_date')->nullable();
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
            $table->dropColumn('payment_due_date');
        });
    }
}
