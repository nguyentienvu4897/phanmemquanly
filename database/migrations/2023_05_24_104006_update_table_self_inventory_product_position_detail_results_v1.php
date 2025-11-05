<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableSelfInventoryProductPositionDetailResultsV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('self_inventory_product_position_detail_results', function (Blueprint $table) {
            $table->float('handled_qty', 12, 2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('self_inventory_product_position_detail_results', function (Blueprint $table) {
            $table->dropColumn('handled_qty');
        });
    }
}
