<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifySaleInQuotationProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('quotation_products', function (Blueprint $table) {
            $table->decimal('sale_percent', 5, 2)->nullable()->change();
            $table->decimal('sale_amount', 16, 4)->nullable()->change();
            $table->decimal('amount_after_sale', 16, 4)->nullable()->change();
            $table->decimal('extra_cost', 16, 4)->nullable()->change();
            $table->decimal('sale_max_percent', 5, 2)->nullable()->change();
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
