<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTablePurchaseInvoiceDeliveries extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchase_invoice_deliveries', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('purchase_invoice_id');
            $table->bigInteger('condition_id');
            $table->bigInteger('start_port_id');
            $table->bigInteger('end_port_id');
            $table->text('address');
            $table->dateTime('time');
            $table->integer('method');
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
        Schema::dropIfExists('purchase_invoice_deliveries');
    }
}
