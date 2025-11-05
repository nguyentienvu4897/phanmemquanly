<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInlandBuyContractNewProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inland_buy_contract_new_products', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('parent_id');
            $table->bigInteger('inland_purchase_invoice_product_id');
            $table->string('pi_number');
            $table->string('pi_date');
            $table->bigInteger('product_id');
            $table->string('product_name');
            $table->string('product_code');
            $table->bigInteger('model_id');
            $table->string('model_name');
            $table->bigInteger('unit_id');
            $table->string('unit_name');
            $table->bigInteger('brand_id');
            $table->string('brand_name');
            $table->bigInteger('origin_id');
            $table->string('origin_name');
            $table->bigInteger('manufacture_id');
            $table->string('manufacture_name');
            $table->string('all_barcodes')->nullable();
            $table->string('hs_code')->nullable();
            $table->float('qty')->default(0);
            $table->string('note')->nullable();
            $table->tinyInteger('type')->default(1);
            $table->float('guarantee')->nullable();
            $table->float('annex_qty')->default(0);
            $table->float('available_qty')->default(0);
            $table->float('arrived_qty')->default(0);
            $table->float('status')->default(1);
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
        Schema::dropIfExists('inland_buy_contract_new_products');
    }
}
