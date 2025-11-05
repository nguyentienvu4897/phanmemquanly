<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableSelfInventoryProductPositionDetail extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('self_inventory_product_position_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('parent_id');
            $table->bigInteger('import_lot_id');
            $table->string('lot_number');
            $table->float('qty', 12, 2)->nullable();
            $table->float('real_qty', 12, 2)->nullable();
            $table->float('handled_qty', 12, 2)->default(0);
            $table->text('note');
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
        Schema::dropIfExists('self_inventory_product_position_details');
    }
}
