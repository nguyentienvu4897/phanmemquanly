<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFirmContractArchToothsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('firm_contract_arch_tooths', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('firm_contract_id')->nullable();
            $table->bigInteger('id_number')->nullable();
            $table->bigInteger('number')->nullable();
            $table->string('name')->nullable();
            $table->bigInteger('product_id')->nullable();
            $table->tinyInteger('jaw')->nullable();
            $table->string('supply')->nullable();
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
        Schema::dropIfExists('firm_contract_arch_tooths');
    }
}
