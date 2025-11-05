<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBorrowExportRequestHasExportRequests extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('borrow_export_request_has_export_requests', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('borrow_export_request_id');
            $table->foreign('borrow_export_request_id', 'berher_bsr_foreign')->references('id')->on('borrow_export_requests');
            $table->unsignedBigInteger('product_export_request_id');
            $table->foreign('product_export_request_id', 'berher_per_foreign')->references('id')->on('product_export_requests');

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
        Schema::dropIfExists('borrow_export_request_has_export_requests');
    }
}
