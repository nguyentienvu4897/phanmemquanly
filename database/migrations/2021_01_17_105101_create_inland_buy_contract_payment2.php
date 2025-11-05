<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInlandBuyContractPayment2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inland_buy_contract_payment2', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('inland_buy_contract2_id');
            $table->foreign('inland_buy_contract2_id')->references('id')->on('inland_buy_contract2');

            $table->integer('index');
            $table->decimal('percent', 5, 2);
            $table->decimal('amount', 16, 2);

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
        Schema::dropIfExists('inland_buy_contract_payment2');
    }
}
