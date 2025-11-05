<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTablePurchaseInvoiceProductDeliveries extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchase_invoice_product_deliveries', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('purchase_invoice_id');
            $table->bigInteger('purchase_invoice_product_id');
            $table->dateTime('delivery_expected_time')->nullable()->comment('dự kiến giao hàng');
            $table->dateTime('expected_port')->nullable()->comment('dự kiến về cảng');
            $table->dateTime('expected_time')->nullable()->comment('dự kiến về kho');
            $table->integer('qty');
            $table->float('price', 16, 2);
            $table->float('amount', 16, 2);
            $table->float('price_after_discount', 16, 2);
            $table->float('amount_after_discount', 16, 2);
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
        Schema::dropIfExists('purchase_invoice_product_deliveries');
    }
}
