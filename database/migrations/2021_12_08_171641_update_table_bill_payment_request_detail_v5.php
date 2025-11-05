<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillPaymentRequestDetailV5 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_payment_request_details', function (Blueprint $table) {
            $table->float('payment_money_manage', 16, 2)->nullable();
            $table->float('payment_money_manage_exchange', 16, 2)->nullable();
            $table->float('payment_money_accountant_debt', 16, 2)->nullable();
            $table->float('payment_money_accountant_debt_exchange', 16, 2)->nullable();
            $table->float('payment_money_chief_accountant', 16, 2)->nullable();
            $table->float('payment_money_chief_accountant_exchange', 16, 2)->nullable();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bill_payment_request_details', function (Blueprint $table) {
            $table->dropColumn('payment_money_manage');
            $table->dropColumn('payment_money_manage_exchange');
            $table->dropColumn('payment_money_accountant_debt');
            $table->dropColumn('payment_money_accountant_debt_exchange');
            $table->dropColumn('payment_money_chief_accountant');
            $table->dropColumn('payment_money_chief_accountant_exchange');
        });
    }
}
