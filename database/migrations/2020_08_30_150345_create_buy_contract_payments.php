<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBuyContractPayments extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('buy_contract_payments', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('buy_contract_id');
            $table->foreign('buy_contract_id')->references('id')->on('buy_contracts');

            $table->integer('index');
            $table->decimal('percent', 5, 2);
            $table->decimal('amount', 16, 2);

            $table->string('payment_method');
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
        Schema::dropIfExists('buy_contract_payments');
    }
}
