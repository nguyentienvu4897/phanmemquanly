<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBuyServiceContractDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('buy_service_contract_details')) {
            Schema::create('buy_service_contract_details', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->bigInteger('buy_service_contract_id')->unsigned();
                $table->bigInteger('cost_id');
                $table->string('cost_name')->nullable();
                $table->string('qty')->default(0);
                $table->string('price')->default(0);
                $table->string('amount')->default(0);
                $table->timestamps();
            });
        }

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('buy_service_contract_details');
    }
}
