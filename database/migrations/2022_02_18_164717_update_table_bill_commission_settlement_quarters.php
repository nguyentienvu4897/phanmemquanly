<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillCommissionSettlementQuarters extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_commission_settlement_quarters', function (Blueprint $table) {
            $table->float('sum_income_quarter', 12, 2)->default(0)->comment('tổng thu nhập từ bán hàng theo quý');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bill_commission_settlement_quarters', function (Blueprint $table) {
            $table->dropColumn('sum_income_quarter');
        });
    }
}
