<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInlandBuyContractNewPayments extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inland_buy_contract_new_payments', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('inland_buy_contract_new_id');
            $table->integer('index');
            $table->float('percent', 16, 2);
            $table->float('amount', 16, 2);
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
        Schema::dropIfExists('inland_buy_contract_new_payments');
    }
}
