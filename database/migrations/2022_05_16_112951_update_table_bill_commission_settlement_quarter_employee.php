<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillCommissionSettlementQuarterEmployee extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_commission_settlement_quarter_employees', function (Blueprint $table) {
            $table->float('progressive_rule_percent')->change();
            $table->float('progressive_offer_percent')->change();
            $table->float('progressive_approval_percent')->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bill_commission_settlement_quarter_employees', function (Blueprint $table) {
            $table->integer('progressive_rule_percent')->change();
            $table->integer('progressive_offer_percent')->change();
            $table->integer('progressive_approval_percent')->change();
        });
    }
}
