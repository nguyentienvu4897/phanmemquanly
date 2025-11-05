<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePositionInventoryHasSpaces extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('position_inventory_has_spaces', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('position_inventory_id');
            $table->foreign('position_inventory_id')->references('id')->on('position_inventories');

            $table->unsignedBigInteger('space_id');
            $table->foreign('space_id')->references('id')->on('spaces');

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
        Schema::dropIfExists('position_inventory_has_spaces');
    }
}
