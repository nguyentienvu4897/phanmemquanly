<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPositionInventoryToInventoryExports extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inventory_exports', function (Blueprint $table) {
            $table->unsignedBigInteger('position_inventory_id')->nullable();
            $table->foreign('position_inventory_id', 'ie_pi')->references('id')->on('position_inventories');
            $table->unsignedBigInteger('position_inventory_detail_id')->nullable();
            $table->foreign('position_inventory_detail_id', 'ie_piipd')->references('id')->on('position_inventory_item_product_details');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inventory_exports', function (Blueprint $table) {
            $table->dropForeign('ie_pi');
            $table->dropColumn('position_inventory_id');
            $table->dropForeign('ie_piipd');
            $table->dropColumn('position_inventory_detail_id');
        });
    }
}
