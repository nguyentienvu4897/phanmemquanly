<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropAccountingQtyInStockPositionDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('stock_position_details', function (Blueprint $table) {
            $table->dropcolumn('accounting_qty');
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
            $table->integer('accounting_qty')->nullable();
        });
    }
}
