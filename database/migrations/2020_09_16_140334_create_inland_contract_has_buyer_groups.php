<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInlandContractHasBuyerGroups extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inland_contract_has_buyer_groups', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('inland_buy_contract_id')->nullable();
            $table->foreign('inland_buy_contract_id')->references('id')->on('inland_buy_contracts');

            $table->unsignedBigInteger('buyer_group_id');
            $table->foreign('buyer_group_id')->references('id')->on('inland_order_request_product_buyer_groups');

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
        Schema::dropIfExists('inland_contract_has_buyer_groups');
    }
}
