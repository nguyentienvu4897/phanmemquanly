<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrderImportContractCosts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('order_import_contract_costs', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id')->references('id')->on('order_import_contracts');

            $table->string('name');
            $table->string('attachment');

            $table->decimal('value', 16, 2);

            $table->unsignedBigInteger('buy_contract_cost_id');
            $table->foreign('buy_contract_cost_id')->references('id')->on('buy_contract_costs');

            $table->unsignedBigInteger('cost_id');
            $table->foreign('cost_id')->references('id')->on('costs');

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
        Schema::dropIfExists('order_import_contract_costs');
    }
}
