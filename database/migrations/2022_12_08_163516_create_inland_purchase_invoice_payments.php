<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInlandPurchaseInvoicePayments extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inland_purchase_invoice_payments', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('inland_purchase_invoice_id');
            $table->float('percent');
            $table->float('amount');
            $table->string('payment_method');
            $table->string('payment_time');
            $table->string('note')->nullable();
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
        Schema::dropIfExists('inland_purchase_invoice_payments');
    }
}
