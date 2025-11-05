<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateActivityHasOtherDeliveryTripAccountingTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('activity_has_other_delivery_trip_accounting', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('warehouse_export_id')->nullable();
            $table->unsignedBigInteger('warehouse_import_id')->nullable();
            $table->unsignedBigInteger('other_delivery_trip_accounting_id');
            $table->unsignedBigInteger('vehicle_id')->nullable();
            $table->unsignedBigInteger('vehicle_owner_id')->nullable();
            $table->unsignedBigInteger('vehicle_company_id')->nullable();
            $table->unsignedBigInteger('payer_employee_id')->nullable();
            $table->unsignedBigInteger('payer_company_id')->nullable();
            $table->boolean('delivery_tax_included')->nullable();
            $table->decimal('total_cost_transition', 16, 2)->nullable();
            $table->decimal('payer_employee_amount', 16, 2)->nullable();
            $table->decimal('payer_company_amount', 16, 2)->nullable();
            $table->decimal('delivery_tax', 16, 2)->nullable();
            $table->decimal('driver_cost', 16, 2)->nullable();
            $table->string('driver_name')->nullable();
            $table->string('driver_phone')->nullable();
            $table->unsignedBigInteger('driver_id')->nullable();
            $table->unsignedBigInteger('company_driver_id')->nullable();
            $table->tinyInteger('is_company_sp')->nullable();
            $table->tinyInteger('is_bulky')->nullable();
            $table->boolean('cost_debt_id')->nullable();
            $table->boolean('work_id')->nullable();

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
        Schema::dropIfExists('activity_has_other_delivery_trip_accounting');
    }
}
