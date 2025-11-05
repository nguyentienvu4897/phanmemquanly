<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInlandBuyContractProductDetail2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inland_buy_contract_product_detail2', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id', 'ibcpd_ibcp')->references('id')->on('inland_buy_contract_product2');

            $table->unsignedBigInteger('inland_buy_contract2_id');
            $table->foreign('inland_buy_contract2_id', 'ibcpd_ibc')->references('id')->on('inland_buy_contract2');

            $table->integer('type');

            $table->unsignedBigInteger('summary_detail_id')->nullable();
            $table->foreign('summary_detail_id', 'ibcpd_iospcd')->references('id')->on('inland_order_summary_product_customer_detail2');

            $table->unsignedBigInteger('inland_order_request2_id')->nullable();
            $table->foreign('inland_order_request2_id', 'ibcpd_ior')->references('id')->on('inland_order_request2');

            $table->unsignedBigInteger('summary_product_id')->nullable();
            $table->foreign('summary_product_id', 'ibcpd_iosp')->references('id')->on('inland_order_summary_product2');

            $table->unsignedBigInteger('product_id');
            $table->foreign('product_id')->references('id')->on('products');

            $table->unsignedBigInteger('unit_id');
            $table->foreign('unit_id')->references('id')->on('units');

            $table->decimal('qty', 10, 2);

            $table->string('customer_name')->nullable();
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->foreign('customer_id')->references('id')->on('customers');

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
        Schema::dropIfExists('inland_buy_contract_product_detail2');
    }
}
