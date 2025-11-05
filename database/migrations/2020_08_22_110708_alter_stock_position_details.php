<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterStockPositionDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('stock_position_details', function (Blueprint $table) {
            $table->renameColumn('quantity', 'qty');
            $table->integer('accounting_qty');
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
            $table->renameColumn('qty', 'quantity');
            $table->dropColumn('accounting_qty');
        });
    }
}
