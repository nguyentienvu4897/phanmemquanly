<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeFieldInBorrowSellRequestProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('borrow_sell_request_products', function (Blueprint $table) {
            $table->unsignedBigInteger('contract_product_id')->nullable()->change();
            $table->unsignedBigInteger('contract_promotion_id')->nullable();
            $table->foreign('contract_promotion_id')->references('id')->on('contract_promotions');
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
            $table->dropForeign(['contract_promotion_id']);
            $table->dropColumn('contract_promotion_id');
        });
    }
}
