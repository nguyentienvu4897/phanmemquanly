<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDeliveryCostAskingRequestCustomers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('delivery_cost_asking_request_customers', function (Blueprint $table) {
            $table->bigIncrements('id');

			$table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id', 'dcarc_dcar')->references('id')->on('delivery_cost_asking_requests');

			$table->unsignedBigInteger('customer_id');
            $table->foreign('customer_id', 'dcarc_c')->references('id')->on('customers');

			$table->integer('shipping_method');

			$table->decimal('cost', 16, 2)->nullable();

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
        Schema::dropIfExists('delivery_cost_asking_request_customers');
    }
}
