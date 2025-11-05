<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmployeeDeliveryPaymentDetailTrips extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('employee_delivery_payment_detail_trips', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id', 'edpdt_edpd')->references('id')->on('employee_delivery_payment_details');

            $table->unsignedBigInteger('employee_delivery_payment_id');
            $table->foreign('employee_delivery_payment_id', 'edpdt_edp')->references('id')->on('employee_delivery_payments');

            $table->unsignedBigInteger('activity_has_delivery_trip_id');
            $table->foreign('activity_has_delivery_trip_id', 'edpdt_ahdt')->references('id')->on('activity_has_delivery_trips');

            $table->unsignedBigInteger('delivery_trip_id');
            $table->foreign('delivery_trip_id')->references('id')->on('delivery_trips');

            $table->decimal('payer_employee_amount', 16, 2);
            $table->decimal('payer_company_amount', 16, 2);

            $table->decimal('approved_payer_employee_amount', 16, 2);
            $table->decimal('approved_payer_company_amount', 16, 2);

            $table->string('note')->nullable();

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
        Schema::dropIfExists('employee_delivery_payment_detail_trips');
    }
}
