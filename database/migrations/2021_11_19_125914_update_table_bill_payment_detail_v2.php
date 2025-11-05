<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillPaymentDetailV2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_payment_details', function (Blueprint $table) {
            $table->renameColumn('payment_money_real', 'payment_money_approve');
            $table->renameColumn('payment_money_real_exchange', 'payment_money_approve_exchange');


        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bill_payment_details', function (Blueprint $table) {
            $table->renameColumn('payment_money_approve', 'payment_money_real');
            $table->renameColumn('payment_money_approve_exchange', 'payment_money_real_exchange');
        });
    }
}
