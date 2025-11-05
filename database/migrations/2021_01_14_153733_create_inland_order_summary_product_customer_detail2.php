<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInlandOrderSummaryProductCustomerDetail2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inland_order_summary_product_customer_detail2', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id', 'iospcd_iospd')->references('id')->on('inland_order_summary_product_detail2');

            $table->unsignedBigInteger('summary_id');
            $table->foreign('summary_id', 'iospcd_ios')->references('id')->on('inland_order_summary2');

            $table->unsignedBigInteger('detail_id');
            $table->foreign('detail_id', 'iospcd_iorpd')->references('id')->on('inland_order_request_product_detail2');

            $table->unsignedBigInteger('inland_order_request2_id');
            $table->foreign('inland_order_request2_id', 'iospcd_ior')->references('id')->on('inland_order_request2');

            $table->string('customer_name');
            $table->unsignedBigInteger('customer_id');
            $table->foreign('customer_id', 'iospcd_c')->references('id')->on('customers');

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
        Schema::dropIfExists('inland_order_summary_product_customer_detail2');
    }
}
