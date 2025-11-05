<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableBillPaymentRequestDetail extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bill_payment_request_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('bill_payment_request_id');
            $table->integer('customer_id')->nullable();
            $table->string('customer_code')->nullable();
            $table->string('customer_name')->nullable();
            $table->integer('supplier_id')->nullable();
            $table->string('supplier_code')->nullable();
            $table->string('supplier_name')->nullable();
            $table->integer('contract_id');
            $table->string('contract_code');
            $table->float('payment_money_request', 16, 2)->default(0);
            $table->float('payment_money_request_exchange', 16, 2)->default(0);
            $table->float('payment_money_approve', 16, 2)->nullable();
            $table->float('payment_money_approve_exchange', 16, 2)->nullable();
            $table->text('note')->nullable();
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
        Schema::dropIfExists('bill_payment_request_details');
    }
}
