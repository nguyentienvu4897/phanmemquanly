<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTablePositionInventoryItemProductDetailV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('position_inventory_item_product_details', function (Blueprint $table) {
            $table->bigInteger('position_inventory_item_product_company_id')->nullable();
            $table->unsignedBigInteger('parent_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('position_inventory_item_product_details', function (Blueprint $table) {
            $table->dropColumn('position_inventory_item_product_company_id');
        });
    }
}
