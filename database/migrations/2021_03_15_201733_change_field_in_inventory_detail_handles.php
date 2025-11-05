<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeFieldInInventoryDetailHandles extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inventory_detail_handles', function (Blueprint $table) {
            $table->dropForeign('idh_ippd');
            $table->dropColumn('parent_id');
            $table->unsignedBigInteger('inventory_detail_id')->nullable();
            $table->foreign('inventory_detail_id', 'idh_ippd')->references('id')->on('inventory_product_position_details');
            $table->unsignedBigInteger('position_inventory_detail_id')->nullable();
            $table->foreign('position_inventory_detail_id', 'idh_piipd')->references('id')->on('position_inventory_item_product_details');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inventory_detail_handles', function (Blueprint $table) {
            $table->dropForeign('idh_ippd');
            $table->dropColumn('inventory_detail_id');
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->foreign('parent_id', 'idh_ippd')->references('id')->on('inventory_product_position_details');
            $table->dropForeign('idh_piipd');
            $table->dropColumn('position_inventory_detail_id');
        });
    }
}
