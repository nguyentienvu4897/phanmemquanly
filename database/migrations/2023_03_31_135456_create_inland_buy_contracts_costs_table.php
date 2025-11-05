<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInlandBuyContractsCostsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inland_buy_contract_costs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('inland_buy_contract_id');
            $table->bigInteger('cost_id');
            $table->string('name');
            $table->float('value', 16, 2)->nullable();
            $table->float('discount_value', 16, 2)->nullable();
            $table->float('root_value', 16, 2)->nullable();
            $table->float('vat_percent')->nullable()->default(0);
            $table->float('vat_cost', 16, 2)->nullable()->default(0);
            $table->float('value_after_vat', 16, 2)->nullable()->default(0);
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
        Schema::dropIfExists('inland_buy_contract_costs');
    }
}
