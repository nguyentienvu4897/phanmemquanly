<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeTypePriceColumnToInvoice2ProductGuarantees extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('invoice2_product_guarantees', function (Blueprint $table) {
            $table->decimal('price', 16, 4)->change();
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
        Schema::table('invoice2_product_guarantees', function (Blueprint $table) {
            $table->decimal('price', 16, 2)->change();
            $table->decimal('price_after_discount', 16, 2)->change();
        });
    }
}
