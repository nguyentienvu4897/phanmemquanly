<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBorrowSellRequestProduct extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('borrow_sell_request_products', function (Blueprint $table) {
            $table->float('export_price', 16 ,2)->default(0);
            $table->float('net_price', 16 ,2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('borrow_sell_request_products', function (Blueprint $table) {
            $table->dropColumn('export_price');
            $table->dropColumn('net_price');
        });
    }
}
