<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableBuyContractAnnexProduct2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('buy_contract_annex_product2', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('parent_id');
            $table->bigInteger('buy_contract_product2_id');
            $table->bigInteger('product_id');
            $table->string('product_name')->nullable();
            $table->bigInteger('unit_id');
            $table->string('unit_name')->nullable();
            $table->bigInteger('model_id');
            $table->string('model_name')->nullable();
            $table->bigInteger('brand_id');
            $table->string('brand_name')->nullable();
            $table->bigInteger('manufacture_id');
            $table->string('manufacture_name')->nullable();
            $table->string('all_barcodes')->nullable();
            $table->float('contract_qty')->default(0);
            $table->float('qty')->default(0);
            $table->float('supplier_price');
            $table->float('total_decrease')->default(0);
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
        Schema::dropIfExists('buy_contract_annex_product2');
    }
}
