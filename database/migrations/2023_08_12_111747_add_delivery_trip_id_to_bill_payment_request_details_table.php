<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDeliveryTripIdToBillPaymentRequestDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_payment_request_details', function (Blueprint $table) {
            $table->integer('delivery_trip_id')->nullable();
            $table->string('delivery_trip_code')->nullable();
            $table->integer('other_delivery_trip_id')->nullable();
            $table->string('other_delivery_trip_code')->nullable();
            $table->integer('delivery_trip_accounting_id')->nullable();
            $table->string('delivery_trip_accounting_code')->nullable();
            $table->integer('other_delivery_trip_accounting_id')->nullable();
            $table->string('other_delivery_trip_accounting_code')->nullable();
            $table->decimal('total_cost_transition',16)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bill_payment_details', function (Blueprint $table) {
            //
        });
    }
}
