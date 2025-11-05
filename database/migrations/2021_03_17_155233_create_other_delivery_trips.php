<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOtherDeliveryTrips extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('other_delivery_trips', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->string('name')->unique();
            $table->unsignedBigInteger('vehicle_id');
            $table->foreign('vehicle_id')->references('id')->on('vehicles');
            $table->unsignedBigInteger('license_plate_id');
            $table->foreign('license_plate_id')->references('id')->on('license_plates');
            $table->unsignedBigInteger('vehicle_owner_id')->nullable();
            $table->foreign('vehicle_owner_id')->references('id')->on('suppliers');
            $table->unsignedBigInteger('vehicle_company_id')->nullable();
            $table->foreign('vehicle_company_id')->references('id')->on('companies');
            $table->unsignedBigInteger('driver_id')->nullable();
            $table->foreign('driver_id')->references('id')->on('drives');
            $table->unsignedBigInteger('company_driver_id')->nullable();
            $table->foreign('company_driver_id')->references('id')->on('employee_infos');
            $table->decimal('km', 10, 2);
            $table->string('start_point');
            $table->string('end_point');
            $table->decimal('road_cost', 16, 2)->default(0);
            $table->decimal('total_cost_transition', 16, 2);
            $table->decimal('driver_cost', 16, 2)->default(0);
            $table->decimal('depreciation', 16, 2)->default(0);

            $table->string('driver_name');
            $table->string('driver_phone');
            $table->string('note')->nullable();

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
        Schema::dropIfExists('other_delivery_trips');
    }
}
