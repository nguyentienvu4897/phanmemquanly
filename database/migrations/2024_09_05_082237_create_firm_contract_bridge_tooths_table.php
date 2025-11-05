<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFirmContractBridgeToothsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('firm_contract_bridge_tooths', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('firm_contract_id')->nullable();
            $table->bigInteger('id_number')->nullable();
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
        Schema::dropIfExists('firm_contract_bridge_tooths');
    }
}
