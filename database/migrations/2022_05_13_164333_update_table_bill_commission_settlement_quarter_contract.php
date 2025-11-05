<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillCommissionSettlementQuarterContract extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_commission_settlement_quarter_contracts', function (Blueprint $table) {
            $table->bigInteger('customer_id')->nullable();
            $table->string('customer_code')->nullable();
            $table->string('customer_name')->nullable();
            $table->bigInteger('exportable_id')->nullable();
            $table->string('exportable_type')->nullable();
            $table->string('exportable_code')->nullable();
            $table->dateTime('date_accounting')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bill_commission_settlement_quarter_contracts', function (Blueprint $table) {
            $table->dropColumn('customer_id');
            $table->dropColumn('customer_code');
            $table->dropColumn('customer_name');
            $table->dropColumn('exportable_id');
            $table->dropColumn('exportable_type');
            $table->dropColumn('exportable_code');
            $table->dropColumn('date_accounting');
        });
    }
}
