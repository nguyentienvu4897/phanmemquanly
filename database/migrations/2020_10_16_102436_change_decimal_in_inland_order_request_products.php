<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeDecimalInInlandOrderRequestProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inland_order_request_products', function (Blueprint $table) {
            $table->decimal('price', 16, 2)->change();
            $table->decimal('supplier_price', 16, 2)->change();
            $table->decimal('suggest_price', 16, 2)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inland_order_request_products', function (Blueprint $table) {
            //
        });
    }
}
