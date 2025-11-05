<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeFieldsInInlandOrderRequestProductDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inland_order_request_product_details', function (Blueprint $table) {
            $table->decimal('qty', 12, 2)->change();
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
        Schema::table('inland_order_request_product_details', function (Blueprint $table) {
            $table->integer('qty')->change();
            $table->integer('allocated_qty')->change();
        });
    }
}
