<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemoveVcInWarehouseExports extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('warehouse_exports', function (Blueprint $table) {
            $table->dropForeign(['vehicle_id']);
            $table->dropColumn('vehicle_id');
            $table->dropForeign(['driver_id']);
            $table->dropColumn('driver_id');
            $table->dropForeign(['company_driver_id']);
            $table->dropColumn('company_driver_id');
            $table->dropForeign(['vehicle_owner_id']);
            $table->dropColumn('vehicle_owner_id');
            $table->dropForeign(['vehicle_company_id']);
            $table->dropColumn('vehicle_company_id');
            $table->dropForeign(['trip_id']);
            $table->dropColumn('trip_id');

            $table->dropColumn('delivery_tax_included');
            $table->dropColumn('driver_name');
            $table->dropColumn('driver_phone');
            $table->dropColumn('driver_cost');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('warehouse_exports', function (Blueprint $table) {
            $table->unsignedBigInteger('vehicle_id')->nullable();
            $table->foreign('vehicle_id')->references('id')->on('vehicles');
            $table->unsignedBigInteger('driver_id')->nullable();
            $table->foreign('driver_id')->references('id')->on('drives');
            $table->unsignedBigInteger('company_driver_id')->nullable();
            $table->foreign('company_driver_id')->references('id')->on('employee_infos');
            $table->unsignedBigInteger('vehicle_owner_id')->nullable();
            $table->foreign('vehicle_owner_id')->references('id')->on('suppliers');
            $table->unsignedBigInteger('vehicle_company_id')->nullable();
            $table->foreign('vehicle_company_id')->references('id')->on('companies');
            $table->unsignedBigInteger('trip_id')->nullable();
            $table->foreign('trip_id')->references('id')->on('delivery_trips');

            $table->boolean('delivery_tax_included')->nullable();
            $table->string('driver_name')->nullable();
            $table->string('driver_phone')->nullable();
            $table->decimal('driver_cost', 16, 2)->nullable();
        });
    }
}
