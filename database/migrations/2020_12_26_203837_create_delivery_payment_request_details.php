<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDeliveryPaymentRequestDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('delivery_payment_request_details', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id')->references('id')->on('delivery_payment_requests');
            $table->boolean('approved')->nullable();
            $table->unsignedBigInteger('product_export_id');
            $table->foreign('product_export_id')->references('id')->on('product_exports');

            $table->unsignedBigInteger('vehicle_owner_id')->nullable();
            $table->foreign('vehicle_owner_id')->references('id')->on('suppliers');
            $table->unsignedBigInteger('vehicle_company_id')->nullable();
            $table->foreign('vehicle_company_id')->references('id')->on('companies');
            $table->unsignedBigInteger('employee_id');
            $table->foreign('employee_id')->references('id')->on('employees');
            $table->dateTime('transition_date');

            $table->string('driver_name');
            $table->string('license_plate');

            $table->decimal('total_km_actual', 10, 2);
            $table->decimal('total_cost_transition', 16, 2);
            $table->decimal('tax', 16, 2);
            $table->decimal('payer_employee_amount', 16, 2);
            $table->decimal('payer_company_amount', 16, 2);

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
        Schema::dropIfExists('delivery_payment_request_details');
    }
}
