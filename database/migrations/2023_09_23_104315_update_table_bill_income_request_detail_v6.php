<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillIncomeRequestDetailV6 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_income_request_details', function (Blueprint $table) {
            $table->float('debt', 16, 2)->default(0);
            $table->float('debt_exchange', 16, 2)->default(0);
            $table->float('interest', 16, 2)->default(0);
            $table->float('interest_exchange', 16, 2)->default(0);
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
            $table->dropColumn('debt');
            $table->dropColumn('debt_exchange');
            $table->dropColumn('interest');
            $table->dropColumn('interest_exchange');
        });
    }
}
