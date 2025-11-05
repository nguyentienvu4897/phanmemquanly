<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInlandBuyContractNewDeliveries extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inland_buy_contract_new_deliveries', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('inland_buy_contract_new_id')->nullable();
            $table->dateTime('time')->nullable();
            $table->string('address')->nullable();
            $table->text('products')->nullable();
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
        Schema::dropIfExists('inland_buy_contract_new_deliveries');
    }
}
