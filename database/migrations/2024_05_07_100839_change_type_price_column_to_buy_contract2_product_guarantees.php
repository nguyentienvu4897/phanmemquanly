<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeTypePriceColumnToBuyContract2ProductGuarantees extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('buy_contract2_product_guarantees', function (Blueprint $table) {
            $table->decimal('price_after_discount', 16, 4)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('buy_contract2_product_guarantees', function (Blueprint $table) {
            $table->decimal('price_after_discount', 16, 2)->change();
        });
    }
}
