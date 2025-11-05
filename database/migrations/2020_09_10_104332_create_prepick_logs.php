<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePrepickLogs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('prepick_logs', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('prepick_stock_detail_id');
            $table->foreign('prepick_stock_detail_id')->references('id')->on('prepick_stock_details');

            $table->unsignedBigInteger('warehouse_prepick_request_detail_id')->nullable();
            $table->foreign('warehouse_prepick_request_detail_id')->references('id')->on('warehouse_prepick_request_details');

            $table->unsignedBigInteger('product_allocation_detail_id')->nullable();
            $table->foreign('product_allocation_detail_id')->references('id')->on('product_allocation_details');

            $table->unsignedBigInteger('product_export_detail_id')->nullable();
            $table->foreign('product_export_detail_id')->references('id')->on('product_export_details');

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
        Schema::dropIfExists('prepick_logs');
    }
}
