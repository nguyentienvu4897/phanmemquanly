<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWarrantyPaymentRequestCostDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('warranty_payment_request_cost_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('warranty_payment_request_id');
            $table->foreign('warranty_payment_request_id', 'warranty_payment_request_1_foreign')->references('id')->on('warranty_payment_requests');
            $table->unsignedBigInteger('warranty_report_id');
            $table->foreign('warranty_report_id')->references('id')->on('warranty_reports');
            $table->string('name');
            $table->string('note')->nullable();
            $table->unsignedInteger('quantity');
            $table->decimal('price', 16, 2);
            $table->decimal('vat_percent', 5, 2)->default(0);
            $table->decimal('total_amount', 16, 2);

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
        Schema::dropIfExists('warranty_payment_request_cost_details');
    }
}
