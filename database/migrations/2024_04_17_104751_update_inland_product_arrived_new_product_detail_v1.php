<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateInlandProductArrivedNewProductDetailV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inland_product_arrived_new_product_details', function (Blueprint $table) {
            $table->bigInteger('inland_order_request_new_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inland_product_arrived_new_product_details', function (Blueprint $table) {
            //
        });
    }
}
