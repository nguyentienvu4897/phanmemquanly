<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductInfoVehicleModelHasLifeTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_info_vehicle_model_has_life', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('product_info_id');
            $table->integer('model_id');
            $table->integer('life_id');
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
        Schema::dropIfExists('product_info_vehicle_model_has_life');
    }
}
