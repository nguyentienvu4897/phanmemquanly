<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillIncomeRequestDetailV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_income_request_details', function (Blueprint $table) {
            $table->float('income_money_request_exchange', 16, 2);
            $table->float('income_money_real', 16, 2)->default(0);
            $table->float('income_money_real_exchange', 16, 2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bill_income_request_details', function (Blueprint $table) {
            $table->dropColumn('income_money_request_exchange');
            $table->dropColumn('income_money_real');
            $table->dropColumn('income_money_real_exchange');
        });
    }
}
