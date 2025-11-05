<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableRootOrderRequestProductV8 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('root_order_request_products', function (Blueprint $table) {
            $table->float('stock_incoming_pi')->default(0);
            $table->float('stock_incoming_contract')->default(0);
            $table->float('stock_incoming_invoice')->default(0);
            $table->float('stock_incoming_product_arrived_notify')->default(0);
            $table->float('stock_incoming_warehouse')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('root_order_request_products', function (Blueprint $table) {
            $table->dropColumn('stock_incoming_pi');
            $table->dropColumn('stock_incoming_contract');
            $table->dropColumn('stock_incoming_invoice');
            $table->dropColumn('stock_incoming_product_arrived_notify');
            $table->dropColumn('stock_incoming_warehouse');
        });
    }
}
