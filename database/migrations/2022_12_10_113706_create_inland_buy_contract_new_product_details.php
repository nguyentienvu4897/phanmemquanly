<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInlandBuyContractNewProductDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inland_buy_contract_new_product_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('parent_id');
            $table->bigInteger('inland_buy_contract_new_id');
            $table->bigInteger('inland_order_request_new_detail_id')->nullable();
            $table->bigInteger('inland_purchase_invoice_customer_id');
            $table->tinyInteger('type');
            $table->bigInteger('inland_summary_detail_id')->nullable();
            $table->bigInteger('inland_order_request_new_id')->nullable();
            $table->bigInteger('inland_order_summary_new_id')->nullable();
            $table->bigInteger('inland_order_summary_new_product_id')->nullable();
            $table->bigInteger('product_id');
            $table->bigInteger('unit_id');
            $table->float('qty')->default(0);
            $table->string('customer_name')->nullable();
            $table->bigInteger('customer_id')->nullable();
            $table->integer('arrived_qty')->default(0);
            $table->integer('annex_qty')->default(0);
            $table->integer('available_qty')->default(0);
            $table->tinyInteger('status')->default(1);
            $table->dateTime('delivery_expected_time');
            $table->dateTime('delivery_expected_time_pi');
            $table->dateTime('expected_time');
            $table->float('price', 16, 2);
            $table->float('price_pi', 16, 2);
            $table->float('vat_percent', 16, 2)->default(0);
            $table->dateTime('date_needed')->nullable();
            $table->string('request_note')->nullable();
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
        Schema::dropIfExists('inland_buy_contract_new_product_details');
    }
}
