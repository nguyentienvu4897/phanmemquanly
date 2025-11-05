<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInlandPurchaseInvoiceProductDeliveries extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inland_purchase_invoice_product_deliveries', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('inland_purchase_invoice_id');
            $table->bigInteger('inland_purchase_invoice_product_id');
            $table->integer('qty')->default(0);
            $table->float('price', 16, 4)->default(0);
            $table->float('amount', 16, 2)->default(0);
            $table->float('price_after_discount', 16, 4)->default(0);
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
        Schema::dropIfExists('inland_purchase_invoice_product_deliveries');
    }
}
