<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvoice2ProductDiscrepanciesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('invoice2_product_discrepancies', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('invoice2_id');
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
            $table->string('annex_addition_json')->nullable();
            $table->bigInteger('idhipp_id')->nullable();
            $table->bigInteger('buy_contract_discrepancy_id')->nullable();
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
        Schema::dropIfExists('invoice2_product_discrepancies');
    }
}
