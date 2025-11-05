<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableBuyContract2Discrepancies extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('buy_contract2_discrepancies', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('buy_contract2_id');
            $table->bigInteger('idhipp_id')->comment('inventory_discrepancy_handling_import_product_plans');
            $table->bigInteger('idhi_id')->comment('inventory_discrepancy_handling_imports');
            $table->string('idhi_code');
            $table->bigInteger('product_id');
            $table->string('product_name')->nullable();
            $table->string('product_code')->nullable();
            $table->string('all_barcodes')->nullable();
            $table->bigInteger('unit_id');
            $table->string('unit_name');
            $table->bigInteger('model_id');
            $table->string('model_name')->nullable();
            $table->float('price', 16, 2)->default(0);
            $table->float('qty')->default(0);
            $table->float('amount', 16, 2)->default(0);
            $table->float('price_after_discount', 16, 2)->default(0);
            $table->float('amount_after_discount', 16, 2)->default(0);
            $table->tinyInteger('customs_declaration')->default(0);
            $table->bigInteger('method')->nullable();
            $table->bigInteger('group_end_port_id')->nullable();
            $table->dateTime('delivery_expected_time')->nullable();
            $table->dateTime('expected_time')->nullable();
            $table->dateTime('expected_port')->nullable();
            $table->float('guarantee', 8, 2)->default(0);
            $table->float('invoice_qty', 8, 2)->default(0);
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
        Schema::dropIfExists('buy_contract2_discrepancies');
    }
}
