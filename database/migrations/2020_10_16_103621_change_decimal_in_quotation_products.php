<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeDecimalInQuotationProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('quotation_products', function (Blueprint $table) {
            $table->decimal('quantity', 16, 2)->change();
            $table->decimal('price', 16, 2)->change();
            $table->decimal('total_amount', 16, 2)->change();
            $table->decimal('sale_amount', 16, 2)->change();
            $table->decimal('amount_after_sale', 16, 2)->change();
            $table->decimal('extra_cost', 16, 2)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('quotation_products', function (Blueprint $table) {
            //
        });
    }
}
