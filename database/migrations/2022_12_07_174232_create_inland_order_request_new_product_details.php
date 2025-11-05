<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInlandOrderRequestNewProductDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inland_order_request_new_product_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('parent_id');
            $table->bigInteger('inland_order_request_new_id');
            $table->bigInteger('root_order_request_product_detail_id');
            $table->bigInteger('customer_id');
            $table->string('customer_name')->nullable();
            $table->integer('qty')->default(0);
            $table->integer('adjusted_qty')->default(0);
            $table->dateTime('date_needed');
            $table->string('note')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->tinyInteger('can_cancel')->default(1);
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
        Schema::dropIfExists('inland_order_request_new_product_details');
    }
}
