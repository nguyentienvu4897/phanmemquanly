<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddArriveQtyColumnToOrderRequestProductDetail2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('order_request_product_detail2', function (Blueprint $table) {
            $table->decimal('arriving_qty', 10, 2)->default(0);
            $table->decimal('arrived_qty', 10, 2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('order_request_product_detail2', function (Blueprint $table) {
            $table->dropColumn('arriving_qty');
            $table->dropColumn('arrived_qty');
        });
    }
}
