<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateServiceContractItems extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('service_contract_items', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id')->references('id')->on('service_contracts');
            $table->unsignedBigInteger('quotation_item_id');
            $table->foreign('quotation_item_id')->references('id')->on('service_quotation_items');
            $table->unsignedBigInteger('service_id');
            $table->foreign('service_id')->references('id')->on('services');
            $table->string('service_name');
            $table->string('service_code');
            $table->decimal('qty', 10, 2);
            $table->decimal('base_workdays', 10, 2);
            $table->decimal('workdays', 10, 2);
            $table->decimal('price', 16, 2);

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
        Schema::dropIfExists('service_contract_items');
    }
}
