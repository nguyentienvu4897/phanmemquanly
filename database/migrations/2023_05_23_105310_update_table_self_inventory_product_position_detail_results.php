<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableSelfInventoryProductPositionDetailResults extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('self_inventory_product_position_detail_results', function (Blueprint $table) {
            $table->string('note')->nullable();
            $table->float('real_qty', 12, 2)->default(0);
            $table->float('diff_qty', 12, 2)->default(0);
            $table->tinyInteger('status')->default(0);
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
            $table->dropColumn('note');
            $table->dropColumn('real_qty');
            $table->dropColumn('diff_qty');
            $table->dropColumn('status');
        });
    }
}
