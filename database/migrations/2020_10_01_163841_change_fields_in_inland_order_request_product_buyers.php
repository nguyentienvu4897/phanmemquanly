<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeFieldsInInlandOrderRequestProductBuyers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inland_order_request_product_buyers', function (Blueprint $table) {
            $table->decimal('qty', 12, 2)->change();
            $table->decimal('qty_in_contract', 12, 2)->change();
            $table->decimal('arrived_qty', 12, 2)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inland_order_request_product_buyers', function (Blueprint $table) {
            $table->integer('qty')->change();
            $table->integer('qty_in_contract')->change();
            $table->integer('arrived_qty')->change();
        });
    }
}
