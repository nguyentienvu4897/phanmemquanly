<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableRootOrderRequestProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('root_order_request_products', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('parent_id');
            $table->bigInteger('unit_id');
            $table->string('unit_name');
            $table->float('price', 16,2);
            $table->bigInteger('product_id');
            $table->bigInteger('model_id');
            $table->string('model_name');
            $table->string('manufacture_name');
            $table->bigInteger('manufacture_id');
            $table->bigInteger('origin_id');
            $table->string('origin_name');
            $table->string('product_name');
            $table->string('code');
            $table->string('all_barcodes');
            $table->float('qty',12,6)->default(0);
            $table->float('adjusted_qty',12,6)->default(0);
            $table->float('contract_qty',12,6)->default(0);
            $table->float('allocated_qty',12,6)->default(0);
            $table->string('note')->nullable();
            $table->text('comment')->nullable();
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
        Schema::dropIfExists('root_order_request_products');
    }
}
