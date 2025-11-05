<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillIncomeRequestDetailV7 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_income_request_details', function (Blueprint $table) {
            $table->float('debt_real', 16, 2)->default(0);
            $table->float('debt_real_exchange', 16, 2)->default(0);
            $table->float('interest_real', 16, 2)->default(0);
            $table->float('interest_real_exchange', 16, 2)->default(0);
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
            $table->dropColumn('debt_real');
            $table->dropColumn('debt_real_exchange');
            $table->dropColumn('interest_real');
            $table->dropColumn('interest_real_exchange');
        });
    }
}
