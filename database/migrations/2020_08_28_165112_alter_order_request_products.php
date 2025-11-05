<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterOrderRequestProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('order_request_products', function (Blueprint $table) {
            $table->integer('qty');
            $table->integer('adjusted_qty');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('order_request_products', function (Blueprint $table) {
            $table->dropColumn('adjusted_qty');
            $table->dropColumn('qty');
        });
    }
}
