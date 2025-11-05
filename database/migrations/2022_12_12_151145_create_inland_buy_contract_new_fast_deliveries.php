<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInlandBuyContractNewFastDeliveries extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inland_buy_contract_new_fast_deliveries', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('inland_buy_contract_new_id');
            $table->bigInteger('employee_id');
            $table->string('employee_name')->nullable();
            $table->string('employee_code')->nullable();
            $table->float('amount', 16, 2);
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
        Schema::dropIfExists('inland_buy_contract_new_fast_deliveries');
    }
}
