<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->text('comment')->nullable();
            $table->unsignedBigInteger('tmp_product_id')->nullable();
            $table->foreign('tmp_product_id')->references('id')->on('tmp_products');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('comment');
            $table->dropForeign(['tmp_product_id']);
            $table->dropColumn('tmp_product_id');
        });
    }
}
