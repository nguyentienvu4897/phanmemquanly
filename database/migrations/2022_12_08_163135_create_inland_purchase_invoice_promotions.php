<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInlandPurchaseInvoicePromotions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inland_purchase_invoice_promotions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('inland_purchase_invoice_id');
            $table->bigInteger('product_id');
            $table->string('product_name')->nullable();
            $table->string('product_code')->nullable();
            $table->string('all_barcodes')->nullable();
            $table->bigInteger('unit_id');
            $table->string('unit_name')->nullable();
            $table->bigInteger('model_id');
            $table->string('model_name')->nullable();
            $table->float('price', 16, 2)->default(0);
            $table->float('qty')->default(0);
            $table->float('amount', 16, 2)->default(0);
            $table->float('price_after_discount', 16, 2)->default(0);
            $table->float('amount_after_discount', 16, 2)->default(0);
            $table->float('vat_percent')->default(0);
            $table->float('vat_cost', 16, 2)->default(0);
            $table->float('amount_after_vat', 16, 2)->default(0);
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
        Schema::dropIfExists('inland_purchase_invoice_promotions');
    }
}
