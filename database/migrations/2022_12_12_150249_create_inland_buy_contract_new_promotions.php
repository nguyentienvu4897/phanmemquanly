<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInlandBuyContractNewPromotions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inland_buy_contract_new_promotions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('inland_buy_contract_new_id');
            $table->bigInteger('product_id');
            $table->string('product_name')->nullable();
            $table->string('product_code')->nullable();
            $table->string('all_barcodes')->nullable();
            $table->bigInteger('unit_id');
            $table->string('unit_name')->nullable();
            $table->bigInteger('model_id');
            $table->string('model_name');
            $table->float('price', 16, 2)->nullable();
            $table->float('qty', 16, 2)->nullable();
            $table->float('amount', 16, 2)->nullable();
            $table->float('price_after_discount', 16, 2)->nullable();
            $table->float('amount_after_discount', 16, 2)->nullable();
            $table->float('vat_percent', 16, 2)->nullable();
            $table->float('vat_cost', 16, 2)->nullable();
            $table->float('amount_after_vat', 16, 2)->nullable();
            $table->tinyInteger('customs_declaration')->nullable();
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
        Schema::dropIfExists('inland_buy_contract_new_promotions');
    }
}
