<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateServiceContractHasQuotations extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('service_contract_has_quotations', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('service_contract_id');
            $table->foreign('service_contract_id')->references('id')->on('service_contracts');
            $table->unsignedBigInteger('service_quotation_id');
            $table->foreign('service_quotation_id')->references('id')->on('service_quotations');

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
        Schema::dropIfExists('service_contract_has_quotations');
    }
}
