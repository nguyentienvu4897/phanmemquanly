<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableBillPaymentDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bill_payment_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('bill_payment_id');
            $table->integer('customer_id')->nullable();
            $table->string('customer_code')->nullable();
            $table->string('customer_name')->nullable();
            $table->integer('supplier_id')->nullable();
            $table->integer('supplier_code')->nullable();
            $table->integer('contract_id');
            $table->integer('contract_code');
            $table->integer('account_dept');
            $table->float('payment_money_request', 16, 2)->default(0);
            $table->float('payment_money_request_exchange', 16, 2)->default(0);
            $table->float('payment_money_real', 16, 2)->default(0);
            $table->float('payment_money_real_exchange', 16, 2)->default(0);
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
        Schema::dropIfExists('bill_payment_details');
    }
}
