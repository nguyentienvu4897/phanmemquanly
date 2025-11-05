<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBuyContractCosts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('buy_contract_costs', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->string('name');
            $table->decimal('value', 16, 2);
            $table->string('attachment');
            $table->unsignedBigInteger('buy_contract2_id');
            $table->foreign('buy_contract2_id')->references('id')->on('buy_contract2');
            $table->unsignedBigInteger('cost_id');
            $table->foreign('cost_id')->references('id')->on('costs');
            $table->decimal('allocated_value', 16, 2)->default(0);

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
        Schema::dropIfExists('buy_contract_costs');
    }
}
