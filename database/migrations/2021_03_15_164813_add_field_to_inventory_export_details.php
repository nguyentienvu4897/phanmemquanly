<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldToInventoryExportDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inventory_export_details', function (Blueprint $table) {
            $table->unsignedBigInteger('position_inventory_item_product_detail_id')->nullable();
            $table->foreign('position_inventory_item_product_detail_id', 'ied_piipd')->references('id')->on('position_inventory_item_product_details');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inventory_export_details', function (Blueprint $table) {
            $table->dropForeign('ied_piipd');
            $table->dropColumn('position_inventory_item_product_detail_id');
        });
    }
}
