<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBuyContractProductDetail2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('buy_contract_product_detail2', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id')->references('id')->on('buy_contract_product2');

            $table->unsignedBigInteger('buy_contract2_id');
            $table->foreign('buy_contract2_id')->references('id')->on('buy_contract2');

            $table->integer('type');

            $table->unsignedBigInteger('summary_detail_id')->nullable();
            $table->foreign('summary_detail_id', 'bcpd_ospcd')->references('id')->on('order_summary_product_customer_detail2');

            $table->unsignedBigInteger('order_request2_id')->nullable();
            $table->foreign('order_request2_id')->references('id')->on('order_request2');

            $table->unsignedBigInteger('order_summary2_id')->nullable();
            $table->foreign('order_summary2_id')->references('id')->on('order_summary2');

            $table->unsignedBigInteger('summary_product_id')->nullable();
            $table->foreign('summary_product_id', 'bcpd_osp')->references('id')->on('order_summary_product2');

            $table->unsignedBigInteger('product_id');
            $table->foreign('product_id')->references('id')->on('products');

            $table->unsignedBigInteger('unit_id');
            $table->foreign('unit_id')->references('id')->on('units');

            $table->decimal('qty', 10, 2);

            $table->string('customer_name')->nullable();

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
        Schema::dropIfExists('buy_contract_product_detail2');
    }
}
