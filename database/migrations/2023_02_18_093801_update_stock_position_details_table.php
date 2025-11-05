<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateStockPositionDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('stock_position_details', function (Blueprint $table) {
            $table->unique(['stock_position_id', 'product_id', 'position_id', 'import_lot_id'], 'row_unique');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('stock_position_details', function (Blueprint $table) {
            $table->dropUnique('row_unique');
        });
    }
}
