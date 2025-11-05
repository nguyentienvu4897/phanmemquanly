<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBorrowSellRequestHasExportRequests extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('borrow_sell_request_has_export_requests', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('borrow_sell_request_id');
            $table->foreign('borrow_sell_request_id', 'bsrher_bsr_foreign')->references('id')->on('borrow_sell_requests');
            $table->unsignedBigInteger('product_export_request_id');
            $table->foreign('product_export_request_id', 'bsrher_per_foreign')->references('id')->on('product_export_requests');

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
        Schema::dropIfExists('borrow_sell_request_has_export_requests');
    }
}
