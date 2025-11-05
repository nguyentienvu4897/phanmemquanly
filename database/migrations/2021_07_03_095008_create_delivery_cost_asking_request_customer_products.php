<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDeliveryCostAskingRequestCustomerProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('delivery_cost_asking_request_customer_products', function (Blueprint $table) {
            $table->bigIncrements('id');

			$table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id', 'dcarcp_dcarc')->references('id')->on('delivery_cost_asking_request_customers');

			$table->unsignedBigInteger('delivery_cost_asking_request_id');
            $table->foreign('delivery_cost_asking_request_id', 'dcarcp_dcar')->references('id')->on('delivery_cost_asking_requests');

			$table->unsignedBigInteger('product_id');
            $table->foreign('product_id', 'dcarcp_p')->references('id')->on('products');

            $table->unsignedBigInteger('unit_id');
            $table->foreign('unit_id', 'dcarcp_u')->references('id')->on('units');

			$table->decimal('qty', 10, 2);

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
        Schema::dropIfExists('delivery_cost_asking_request_customer_products');
    }
}
