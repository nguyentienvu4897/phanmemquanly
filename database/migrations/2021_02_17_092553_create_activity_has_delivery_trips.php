<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateActivityHasDeliveryTrips extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('activity_has_delivery_trips', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('warehouse_export_id')->nullable();
            $table->foreign('warehouse_export_id')->references('id')->on('warehouse_exports');

            $table->unsignedBigInteger('warehouse_import_id')->nullable();
            $table->foreign('warehouse_import_id')->references('id')->on('warehouse_imports');

            $table->unsignedBigInteger('delivery_trip_id');
            $table->foreign('delivery_trip_id')->references('id')->on('delivery_trips');

            $table->unsignedBigInteger('vehicle_id')->nullable();
            $table->foreign('vehicle_id')->references('id')->on('vehicles');

            $table->unsignedBigInteger('vehicle_owner_id')->nullable();
            $table->foreign('vehicle_owner_id')->references('id')->on('suppliers');

            $table->unsignedBigInteger('vehicle_company_id')->nullable();
            $table->foreign('vehicle_company_id')->references('id')->on('companies');

            $table->unsignedBigInteger('payer_employee_id')->nullable();
            $table->foreign('payer_employee_id')->references('id')->on('employees');

            $table->unsignedBigInteger('payer_company_id')->nullable();
            $table->foreign('payer_company_id')->references('id')->on('companies');

            $table->boolean('delivery_tax_included')->nullable();

            $table->decimal('total_cost_transition', 16, 2)->nullable();
            $table->decimal('payer_employee_amount', 16, 2)->nullable();
            $table->decimal('payer_company_amount', 16, 2)->nullable();
            $table->decimal('delivery_tax', 16, 2)->nullable();
            $table->decimal('driver_cost', 16, 2)->nullable();

            $table->string('driver_name')->nullable();
            $table->string('driver_phone')->nullable();

            $table->unsignedBigInteger('driver_id')->nullable();
            $table->foreign('driver_id')->references('id')->on('drives');

            $table->unsignedBigInteger('company_driver_id')->nullable();
            $table->foreign('company_driver_id')->references('id')->on('employee_infos');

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
        Schema::dropIfExists('activity_has_delivery_trips');
    }
}
