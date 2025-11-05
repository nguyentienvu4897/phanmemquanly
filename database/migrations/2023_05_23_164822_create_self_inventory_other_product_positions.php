<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSelfInventoryOtherProductPositions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('self_inventory_other_product_positions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('self_inventory_id');
            $table->bigInteger('self_inventory_other_product_id');
            $table->bigInteger('position_id');
            $table->string('position_name');
            $table->string('position_code');
            $table->bigInteger('warehouse_id');
            $table->float('real_qty', 12, 2)->default(0);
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
        Schema::dropIfExists('self_inventory_other_product_positions');
    }
}
