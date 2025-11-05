<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeFieldsInOrderRequestProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('order_request_products', function (Blueprint $table) {
            $table->decimal('qty', 12, 2)->change();
            $table->decimal('adjusted_qty', 12, 2)->change();
            $table->decimal('allocated_qty', 12, 2)->change();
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
            $table->integer('qty')->change();
            $table->integer('adjusted_qty')->change();
            $table->integer('allocated_qty')->change();
        });
    }
}
