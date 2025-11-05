<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableInlandOrderRequestProduct2V1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inland_order_request_product2', function (Blueprint $table) {
            $table->bigInteger('root_order_request_product_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inland_order_request_product2', function (Blueprint $table) {
            $table->dropColumn('root_order_request_product_id');
        });
    }
}
