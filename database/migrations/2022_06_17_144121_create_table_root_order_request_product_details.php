<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableRootOrderRequestProductDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('root_order_request_product_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('parent_id');
            $table->bigInteger('root_order_request_id');
            $table->bigInteger('customer_id');
            $table->string('customer_name');
            $table->float('qty', 16, 2);
            $table->float('adjusted_qty', 16, 2);
            $table->float('contract_qty', 16, 2);
            $table->float('allocated_qty', 16, 2);
            $table->dateTime('date_needed');
            $table->text('note')->nullable();
            $table->tinyInteger('status')->default(1);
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
        Schema::dropIfExists('root_order_request_product_details');
    }
}
