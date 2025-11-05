<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToOrderRequestProductDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('order_request_product_details', function (Blueprint $table) {
            $table->integer('adjusted_qty')->nullable();
            $table->integer('allocated_qty')->nullable();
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
            $table->dropColumn('adjusted_qty');
            $table->dropColumn('allocated_qty');
        });
    }
}
