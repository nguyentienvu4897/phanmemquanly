<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBorrowExportRequestProductDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('borrow_export_request_product_details', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id')->references('id')->on('borrow_export_request_products');

            $table->unsignedBigInteger('request_id');
            $table->foreign('request_id')->references('id')->on('borrow_export_requests');

            $table->unsignedBigInteger('product_export_request_id');
            $table->foreign('product_export_request_id', 'berpd_per_foreign')->references('id')->on('product_export_requests');

            $table->unsignedBigInteger('product_export_request_detail_id');
            $table->foreign('product_export_request_detail_id', 'berpd_perd_foreign')->references('id')->on('product_export_request_details');

            $table->unsignedBigInteger('product_id');
            $table->foreign('product_id')->references('id')->on('products');

            $table->unsignedBigInteger('unit_id');
            $table->foreign('unit_id')->references('id')->on('units');

            $table->decimal('qty', 12, 2);
            $table->decimal('approved_qty', 12, 2);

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
        Schema::dropIfExists('borrow_export_request_product_details');
    }
}
