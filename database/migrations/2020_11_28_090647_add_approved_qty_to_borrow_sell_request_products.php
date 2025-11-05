<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddApprovedQtyToBorrowSellRequestProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('borrow_sell_request_products', function (Blueprint $table) {
            $table->decimal('approved_qty')->default(0);
            $table->decimal('returned_qty')->default(0);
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
            $table->dropColumn('approved_qty');
            $table->dropColumn('returned_qty');
        });
    }
}
