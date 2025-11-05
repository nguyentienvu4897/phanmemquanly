<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVehicleModelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vehicle_models', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->string('note')->nullable();
            $table->unsignedBigInteger('vehicle_manufact_id');
            $table->unsignedBigInteger('vehicle_brand_id');
            $table->foreign('vehicle_manufact_id')->references('id')->on('vehicle_manufacts');
            $table->foreign('vehicle_brand_id')->references('id')->on('vehicle_brands');
            $table->unsignedBigInteger('created_by');
            $table->foreign('created_by')->references('id')->on('employees');
            $table->unsignedBigInteger('updated_by');
            $table->foreign('updated_by')->references('id')->on('employees');
            $table->integer('status');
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
        Schema::dropIfExists('vehicle_models');
    }
}
