<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePositionInventoryHasHouses extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('position_inventory_has_houses', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('position_inventory_id');
            $table->foreign('position_inventory_id')->references('id')->on('position_inventories');

            $table->unsignedBigInteger('house_id');
            $table->foreign('house_id')->references('id')->on('houses');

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
        Schema::dropIfExists('position_inventory_has_houses');
    }
}
