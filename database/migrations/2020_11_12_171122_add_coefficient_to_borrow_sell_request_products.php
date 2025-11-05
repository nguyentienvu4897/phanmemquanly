<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCoefficientToBorrowSellRequestProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('borrow_sell_request_products', function (Blueprint $table) {
            $table->decimal('unit_coefficient', 12, 2)->default(1);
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
            $table->dropColumn('unit_coefficient');
        });
    }
}
