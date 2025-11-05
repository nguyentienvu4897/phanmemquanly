<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTablePurchaseInvoice extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchase_invoices', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('order_summary2_id');
            $table->bigInteger('order_summary2_code');
            $table->string('pi_number');
            $table->string('pi_date');
            $table->bigInteger('supplier_id');
            $table->string('supplier_name');
            $table->string('supplier_code');
            $table->bigInteger('currency_id');
            $table->string('currency');
            $table->bigInteger('brand_id')->nullable();
            $table->string('brand_name')->nullable();
            $table->bigInteger('manufacture_id')->nullable();
            $table->string('manufacture_name')->nullable();
            $table->bigInteger('buyer_id');
            $table->string('note')->nullable();
            $table->string('attachments')->nullable();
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
        Schema::dropIfExists('purchase_invoices');
    }
}
