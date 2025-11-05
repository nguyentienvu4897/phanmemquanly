<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropFieldInBuyRequestProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('buy_request_products', function (Blueprint $table) {
            $table->dropColumn('pre_supplier_price');
            $table->dropColumn('allocation');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('buy_request_products', function (Blueprint $table) {
            $table->decimal('pre_supplier_price')->default(0);
            $table->decimal('allocation')->default(0);
        });
    }
}
