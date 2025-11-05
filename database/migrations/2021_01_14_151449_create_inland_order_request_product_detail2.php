<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInlandOrderRequestProductDetail2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inland_order_request_product_detail2', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id', 'iorpd_iorp')->references('id')->on('inland_order_request_product2');

            $table->unsignedBigInteger('inland_order_request2_id');
            $table->foreign('inland_order_request2_id', 'iorpd_ior')->references('id')->on('inland_order_request2');

            $table->unsignedBigInteger('customer_id');
            $table->foreign('customer_id', 'iorpd_c')->references('id')->on('customers');
            $table->string('customer_name')->nullable();

            $table->decimal('qty', 10, 2);
            $table->decimal('adjusted_qty', 10, 2);
            $table->decimal('contract_qty', 10, 2)->default(0);
            $table->decimal('allocated_qty', 10, 2)->default(0);

            $table->date('date_needed');
            $table->string('note')->nullable();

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
        Schema::dropIfExists('inland_order_request_product_detail2');
    }
}
