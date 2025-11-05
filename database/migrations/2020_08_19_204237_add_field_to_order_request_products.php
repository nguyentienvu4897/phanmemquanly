<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldToOrderRequestProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('order_request_products', function (Blueprint $table) {
            $table->unsignedBigInteger('origin_id');
            $table->foreign('origin_id')->references('id')->on('origins');
            $table->string('origin_name');
            $table->decimal('price', 16, 2);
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
            $table->dropColumn('origin_name');
            $table->dropForeign(['origin_id']);
            $table->dropColumn('origin_id');
            $table->dropColumn('price');
        });
    }
}
