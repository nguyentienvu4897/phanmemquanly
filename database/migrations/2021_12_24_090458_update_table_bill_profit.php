<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillProfit extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_profits', function (Blueprint $table) {
            $table->float('sum_money_debt', 16, 2)->default(0);
            $table->float('sum_money_has', 16, 2)->default(0);
            $table->float('sum_money_interest', 16, 2)->default(0);
            $table->float('money_calculate_interest_begin', 16, 2)->default(0);
            $table->float('money_interest_begin', 16, 2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bill_profits', function (Blueprint $table) {
            $table->float('sum_money_debt');
            $table->float('sum_money_has');
            $table->float('sum_money_interest');
            $table->float('money_calculate_interest_begin');
            $table->float('money_interest_begin');
        });
    }
}
