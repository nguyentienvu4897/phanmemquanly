<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrderSummaryProductCustomerDetail2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('order_summary_product_customer_detail2', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id')->references('id')->on('order_summary_product2');

            $table->unsignedBigInteger('summary_id');
            $table->foreign('summary_id')->references('id')->on('order_summary2');

            $table->unsignedBigInteger('detail_id');
            $table->foreign('detail_id', 'ospcd_orpd')->references('id')->on('order_request_product_detail2');

            $table->unsignedBigInteger('order_request2_id');
            $table->foreign('order_request2_id')->references('id')->on('order_request2');

            $table->string('customer_name');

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
        Schema::dropIfExists('order_summary_product_customer_detail2');
    }
}
