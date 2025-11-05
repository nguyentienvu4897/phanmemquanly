<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOtherDeliveryPaymentRequestDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('other_delivery_payment_request_details', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id', 'odprd_odpr')->references('id')->on('other_delivery_payment_requests');
            $table->boolean('approved')->nullable();

            $table->unsignedBigInteger('vehicle_owner_id')->nullable();
            $table->foreign('vehicle_owner_id', 'odprd_s')->references('id')->on('suppliers');
            $table->unsignedBigInteger('vehicle_company_id')->nullable();
            $table->foreign('vehicle_company_id', 'odprd_c')->references('id')->on('companies');

            $table->unsignedBigInteger('other_delivery_trip_id');
            $table->foreign('other_delivery_trip_id', 'odprd_odt')->references('id')->on('other_delivery_trips');

            $table->string('driver_name');
            $table->string('license_plate');

            $table->string('note');

            $table->decimal('km', 10, 2);
            $table->decimal('total_cost_transition', 16, 2);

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
        Schema::dropIfExists('other_delivery_payment_request_details');
    }
}
