<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeFieldsInOrderRequestProductDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('order_request_product_details', function (Blueprint $table) {
            $table->decimal('qty', 12, 2)->change();
            $table->decimal('adjusted_qty', 12, 2)->nullable()->change();
            $table->decimal('allocated_qty', 12, 2)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('order_request_product_details', function (Blueprint $table) {
            $table->integer('qty')->change();
            $table->integer('adjusted_qty')->nullable()->change();
            $table->integer('allocated_qty')->nullable()->change();
        });
    }
}
