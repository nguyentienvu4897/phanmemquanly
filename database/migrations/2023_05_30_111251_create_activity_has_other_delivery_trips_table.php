<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateActivityHasOtherDeliveryTripsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('activity_has_other_delivery_trips', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('warehouse_export_id')->nullable();
            $table->integer('warehouse_import_id')->nullable();
            $table->integer('other_delivery_trip_id');
            $table->integer('vehicle_id')->nullable();
            $table->integer('vehicle_owner_id')->nullable();
            $table->integer('vehicle_company_id')->nullable();
            $table->integer('payer_employee_id')->nullable();
            $table->integer('payer_company_id')->nullable();
            $table->tinyInteger('delivery_tax_included')->nullable();
            $table->decimal('total_cost_transition', 16)->nullable();
            $table->decimal('payer_employee_amount', 16)->nullable();
            $table->decimal('payer_company_amount', 16)->nullable();
            $table->decimal('delivery_tax', 16)->nullable();
            $table->decimal('driver_cost', 16)->nullable();
            $table->string('driver_name')->nullable();
            $table->string('driver_phone')->nullable();
            $table->integer('driver_id')->nullable();
            $table->integer('company_driver_id')->nullable();
            $table->tinyInteger('object_pay')->nullable();
            $table->tinyInteger('is_company_sp')->nullable();
            $table->tinyInteger('is_bulky')->nullable();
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
        Schema::dropIfExists('activity_has_other_delivery_trips');
    }
}
