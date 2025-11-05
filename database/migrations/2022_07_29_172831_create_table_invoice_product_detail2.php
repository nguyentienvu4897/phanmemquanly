<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableInvoiceProductDetail2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('invoice_product_detail2', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('parent_id');
            $table->bigInteger('invoice2_id');
            $table->bigInteger('buy_contract_detail2_id');
            $table->bigInteger('order_request2_id');
            $table->bigInteger('product_id');
            $table->bigInteger('unit_id');
            $table->bigInteger('customer_id');
            $table->string('customer_name')->nullable();
            $table->float('qty')->default(0);
            $table->tinyInteger('status')->default(0);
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
        Schema::dropIfExists('invoice_product_detail2');
    }
}
