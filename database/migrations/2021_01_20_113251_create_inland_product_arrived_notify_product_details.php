<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInlandProductArrivedNotifyProductDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inland_product_arrived_notify_product_details', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id', 'ipanpd_ipanp')->references('id')->on('inland_product_arrived_notify_products');

            $table->unsignedBigInteger('inland_product_arrived_notify_id');
            $table->foreign('inland_product_arrived_notify_id', 'ipanpd_ipan')->references('id')->on('inland_product_arrived_notifies');

            $table->unsignedBigInteger('contract_detail_id')->nullable();
            $table->foreign('contract_detail_id', 'ipanpd_ibcpd')->references('id')->on('inland_buy_contract_product_detail2');

            $table->unsignedBigInteger('product_id');
            $table->foreign('product_id', 'ipanpd_p')->references('id')->on('products');

            $table->unsignedBigInteger('unit_id');
            $table->foreign('unit_id', 'ipanpd_u')->references('id')->on('units');

            $table->decimal('qty', 10, 2);
            $table->decimal('unit_coefficient', 10, 2);
            $table->decimal('supplier_price', 16, 2);

            $table->unsignedBigInteger('customer_id')->nullable();
            $table->foreign('customer_id', 'ipanpd_c')->references('id')->on('customers');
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
        Schema::dropIfExists('inland_product_arrived_notify_product_details');
    }
}
