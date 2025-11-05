<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBuyServiceContractPayments extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('buy_service_contract_payments', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('buy_service_contract_id');
            $table->tinyInteger('index');
            $table->decimal('percent', 8, 2)->default(0);
            $table->decimal('amount', 16, 2)->default(0);
            $table->string('payment_method')->nullable();
            $table->string('note')->nullable();
            $table->string('payment_time')->nullable();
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
        Schema::dropIfExists('buy_service_contract_payments');
    }
}
