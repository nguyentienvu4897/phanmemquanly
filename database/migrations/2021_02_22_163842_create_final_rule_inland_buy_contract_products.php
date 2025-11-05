<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFinalRuleInlandBuyContractProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('final_rule_inland_buy_contract_products', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id', 'fribcp_ribc')->references('id')->on('rule_inland_buy_contracts');
            $table->unsignedBigInteger('product_id');
            $table->foreign('product_id', 'fribcp_p')->references('id')->on('products');
            $table->string('product_name');
            $table->unsignedBigInteger('model_id');
            $table->foreign('model_id', 'fribcp_pm')->references('id')->on('product_models');
            $table->string('model_name');
            $table->unsignedBigInteger('unit_id');
            $table->foreign('unit_id', 'fribcp_u')->references('id')->on('units');
            $table->string('unit_name');
            $table->unsignedBigInteger('brand_id');
            $table->foreign('brand_id', 'fribcp_b')->references('id')->on('brands');
            $table->string('brand_name');
            $table->unsignedBigInteger('origin_id');
            $table->foreign('origin_id', 'fribcp_o')->references('id')->on('origins');
            $table->string('origin_name');
            $table->unsignedBigInteger('manufacture_id');
            $table->foreign('manufacture_id', 'fribcp_m')->references('id')->on('manufactures');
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
        Schema::dropIfExists('final_rule_inland_buy_contract_products');
    }
}
