<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldToPositionInventoryItemProductDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('position_inventory_item_product_details', function (Blueprint $table) {
            $table->decimal('handled_qty', 10, 2)->default(0);
            $table->string('note')->nullable();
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
            $table->dropColumn('handled_qty');
            $table->dropColumn('note');
        });
    }
}
