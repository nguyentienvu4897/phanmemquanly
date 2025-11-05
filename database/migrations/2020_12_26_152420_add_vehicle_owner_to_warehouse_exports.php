<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddVehicleOwnerToWarehouseExports extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('warehouse_exports', function (Blueprint $table) {
            $table->unsignedBigInteger('vehicle_owner_id')->nullable();
            $table->foreign('vehicle_owner_id')->references('id')->on('suppliers');
            $table->unsignedBigInteger('vehicle_company_id')->nullable();
            $table->foreign('vehicle_company_id')->references('id')->on('companies');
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
            $table->dropForeign(['vehicle_owner_id']);
            $table->dropColumn('vehicle_owner_id');
            $table->dropForeign(['vehicle_company_id']);
            $table->dropColumn('vehicle_company_id');
        });
    }
}
