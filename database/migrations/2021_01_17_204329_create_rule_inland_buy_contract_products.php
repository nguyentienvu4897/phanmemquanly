<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRuleInlandBuyContractProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('rule_inland_buy_contract_products', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id', 'ribcp_ribc')->references('id')->on('rule_inland_buy_contracts');
            $table->unsignedBigInteger('product_id');
            $table->foreign('product_id', 'ribcp_p')->references('id')->on('products');
            $table->string('product_name');
            $table->unsignedBigInteger('model_id');
            $table->foreign('model_id', 'ribcp_pm')->references('id')->on('product_models');
            $table->string('model_name');
            $table->unsignedBigInteger('unit_id');
            $table->foreign('unit_id', 'ribcp_u')->references('id')->on('units');
            $table->string('unit_name');
            $table->unsignedBigInteger('brand_id');
            $table->foreign('brand_id', 'ribcp_b')->references('id')->on('brands');
            $table->string('brand_name');
            $table->unsignedBigInteger('origin_id');
            $table->foreign('origin_id', 'ribcp_o')->references('id')->on('origins');
            $table->string('origin_name');
            $table->unsignedBigInteger('manufacture_id');
            $table->foreign('manufacture_id', 'ribcp_m')->references('id')->on('manufactures');
            $table->string('manufacture_name');
            $table->string('code');
            $table->decimal('supplier_price', 16, 2);
            $table->string('note')->nullable();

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
        Schema::dropIfExists('rule_inland_buy_contract_products');
    }
}
