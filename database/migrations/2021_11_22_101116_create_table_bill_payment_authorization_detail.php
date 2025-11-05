<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableBillPaymentAuthorizationDetail extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bill_payment_authorization_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('bill_payment_authorization_id');
            $table->integer('contract_id');
            $table->string('contract_code');
            $table->float('payment_money_request', 16, 2);
            $table->float('payment_money_request_exchange', 16, 2);
            $table->float('payment_money_approve', 16, 2);
            $table->float('payment_money_approve_exchange', 16, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bill_payment_authorization_details');
    }
}
