<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterInlandOrderRequestProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inland_order_request_products', function (Blueprint $table) {
            $table->unsignedBigInteger('request_supplier_id')->nullable();
            $table->foreign('request_supplier_id')->references('id')->on('inland_order_request_suppliers');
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
            $table->dropForeign(['request_supplier_id']);
            $table->dropColumn('request_supplier_id');
        });
    }
}
