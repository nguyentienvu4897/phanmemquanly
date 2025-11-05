<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTablePurchaseInvoiceProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchase_invoice_products', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('purchase_invoice_id');
            $table->bigInteger('order_summary_product2_id');
            $table->bigInteger('product_id');
            $table->string('product_code')->nullable();
            $table->string('product_name')->nullable();
            $table->bigInteger('unit_id')->nullable();
            $table->string('unit_name')->nullable();
            $table->bigInteger('model_id')->nullable();
            $table->string('model_name')->nullable();
            $table->string('all_barcodes')->nullable();
            $table->integer('guarantee')->default(0);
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
        Schema::dropIfExists('purchase_invoice_products');
    }
}
