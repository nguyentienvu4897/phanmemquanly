<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrderImportContracts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('order_import_contracts', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('order_import_request_id')->nullable();
            $table->foreign('order_import_request_id')->references('id')->on('order_import_requests');

            $table->unsignedBigInteger('buy_contract2_id');
            $table->foreign('buy_contract2_id')->references('id')->on('buy_contract2');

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
        Schema::dropIfExists('order_import_contracts');
    }
}
