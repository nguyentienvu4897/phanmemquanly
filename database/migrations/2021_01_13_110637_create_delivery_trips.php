<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDeliveryTrips extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('delivery_trips', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->string('name');
            $table->unsignedBigInteger('vehicle_id');
            $table->foreign('vehicle_id')->references('id')->on('vehicles');

            $table->unsignedBigInteger('license_plate_id');
            $table->foreign('license_plate_id')->references('id')->on('license_plates');
            $table->unsignedBigInteger('vehicle_owner_id')->nullable();
            $table->foreign('vehicle_owner_id')->references('id')->on('suppliers');
            $table->unsignedBigInteger('vehicle_company_id')->nullable();
            $table->foreign('vehicle_company_id')->references('id')->on('companies');

            $table->unsignedBigInteger('road_id')->nullable();
            $table->foreign('road_id')->references('id')->on('roads');
            $table->unsignedBigInteger('driver_id')->nullable();
            $table->foreign('driver_id')->references('id')->on('drives');
            $table->unsignedBigInteger('company_driver_id')->nullable();
            $table->foreign('company_driver_id')->references('id')->on('employees');

            $table->decimal('total_km_actual', 10, 2)->nullable();
            $table->decimal('total_cost_transition', 16, 2)->nullable();
            $table->decimal('delivery_tax', 16, 2)->nullable();
            $table->decimal('driver_cost', 16, 2)->nullable();

            $table->string('note')->nullable();
            $table->boolean('delivery_tax_included')->nullable();

            $table->string('driver_name')->nullable();
            $table->string('driver_phone')->nullable();

            $table->integer('total_packages')->nullable();
            $table->decimal('loading_cost', 16, 2)->nullable();
            $table->string('loading_note')->nullable();

            $table->integer('status');

            $table->dateTime('approved_time')->nullable();

            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('created_by')->references('id')->on('employees');
            $table->foreign('updated_by')->references('id')->on('employees');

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
        Schema::dropIfExists('delivery_trips');
    }
}
