<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePrepickTransfer2Details extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('prepick_transfer2_details', function (Blueprint $table) {
            $table->bigIncrements('id');

			$table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id')->references('id')->on('prepick_transfer2');

			$table->boolean('approve')->default(false);

			$table->unsignedBigInteger('product_id');
            $table->foreign('product_id')->references('id')->on('products');
			$table->string('product_name');
			$table->string('code');

            $table->unsignedBigInteger('unit_id');
            $table->foreign('unit_id')->references('id')->on('units');
			$table->string('unit_name');

            $table->decimal('qty', 12, 2);

            $table->unsignedBigInteger('from_prepick_stock_detail_id');
            $table->foreign('from_prepick_stock_detail_id')->references('id')->on('prepick_stock_details');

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
        Schema::dropIfExists('prepick_transfer2_details');
    }
}
