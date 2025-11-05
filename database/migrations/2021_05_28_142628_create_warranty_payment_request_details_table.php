<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWarrantyPaymentRequestDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('warranty_payment_request_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('warranty_payment_request_id');
            $table->foreign('warranty_payment_request_id', 'warranty_payment_request_foreign')->references('id')->on('warranty_payment_requests');
            $table->unsignedBigInteger('warranty_report_id');
            $table->foreign('warranty_report_id')->references('id')->on('warranty_reports');
            $table->integer('status')->nullable();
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
        Schema::dropIfExists('warranty_payment_request_details');
    }
}
