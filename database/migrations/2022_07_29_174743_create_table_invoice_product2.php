<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableInvoiceProduct2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('invoice_product2', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('parent_id');
            $table->bigInteger('buy_contract_product2_id');
            $table->bigInteger('product_id');
            $table->string('product_code')->nullable();
            $table->string('product_name')->nullable();
            $table->bigInteger('model_id');
            $table->string('model_name')->nullable();
            $table->bigInteger('unit_id');
            $table->string('unit_name')->nullable();
            $table->bigInteger('brand_id');
            $table->string('brand_name')->nullable();
            $table->bigInteger('origin_id');
            $table->string('origin_name')->nullable();
            $table->bigInteger('manufacture_id');
            $table->string('manufacture_name')->nullable();
            $table->string('all_barcodes')->nullable();
            $table->float('qty')->nullable();
            $table->float('supplier_price')->default(0);
            $table->float('total_amount')->default(0);
            $table->text('note')->nullable();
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
        Schema::dropIfExists('invoice_product2');
    }
}
