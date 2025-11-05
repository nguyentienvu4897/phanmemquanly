<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSettlementContractTabs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('settlement_contract_tabs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('settlement_id');
            $table->bigInteger('contractable_id');
            $table->string('contractable_type');
            $table->string('contract_code');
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
        Schema::dropIfExists('settlement_contract_tabs');
    }
}
