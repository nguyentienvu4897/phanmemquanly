<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInlandPurchaseInvoiceDeliveries extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inland_purchase_invoice_deliveries', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('inland_purchase_invoice_id');
            $table->string('address')->nullable();
            $table->dateTime('time')->nullable();
            $table->text('products')->nullable();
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
        Schema::dropIfExists('inland_purchase_invoice_deliveries');
    }
}
