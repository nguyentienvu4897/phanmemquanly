<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInlandOrderSummaryProductDetail2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inland_order_summary_product_detail2', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id', 'iospd_iosp')->references('id')->on('inland_order_summary_product2');

            $table->unsignedBigInteger('summary_id');
            $table->foreign('summary_id', 'iospd_ios')->references('id')->on('inland_order_summary2');

            $table->unsignedBigInteger('product_id');
            $table->foreign('product_id')->references('id')->on('products');

            $table->unsignedBigInteger('inland_order_request2_id');
            $table->foreign('inland_order_request2_id', 'iospd_ior')->references('id')->on('inland_order_request2');

            $table->decimal('qty');
            $table->decimal('reduction')->default(0);
            $table->decimal('adjusted_qty');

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
        Schema::dropIfExists('inland_order_summary_product_detail2');
    }
}
