<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWrServiceContractPayments extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('wr_service_contract_payments', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('wr_service_contract_id');
            $table->float('amount', 16, 2)->default(0);
            $table->float('percent');
            $table->tinyInteger('index');
            $table->string('addition_content')->nullable();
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
        Schema::dropIfExists('wr_service_contract_payments');
    }
}
