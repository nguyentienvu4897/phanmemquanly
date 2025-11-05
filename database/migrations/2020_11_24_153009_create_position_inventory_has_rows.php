<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePositionInventoryHasRows extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('position_inventory_has_rows', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('position_inventory_id');
            $table->foreign('position_inventory_id')->references('id')->on('position_inventories');

            $table->unsignedBigInteger('row_id');
            $table->foreign('row_id')->references('id')->on('rows');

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
        Schema::dropIfExists('position_inventory_has_rows');
    }
}
