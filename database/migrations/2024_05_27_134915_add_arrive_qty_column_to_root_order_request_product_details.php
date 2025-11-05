<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddArriveQtyColumnToRootOrderRequestProductDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('root_order_request_product_details', function (Blueprint $table) {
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
        Schema::table('root_order_request_product_details', function (Blueprint $table) {
            $table->dropColumn('arriving_qty');
            $table->dropColumn('arrived_qty');
        });
    }
}
