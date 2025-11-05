<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTablePositionInventoryItemProductDetailResultsV2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('position_inventory_item_product_detail_results', function (Blueprint $table) {
            $table->tinyInteger('inventory_all')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('position_inventory_item_product_detail_results', function (Blueprint $table) {
            $table->dropColumn('inventory_all');
        });
    }
}
