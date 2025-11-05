<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldToOrderSummaryProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('order_summary_products', function (Blueprint $table) {
            $table->integer('addition');
            $table->integer('total_qty');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('order_summary_products', function (Blueprint $table) {
            $table->dropColumn('addition');
            $table->dropColumn('total_qty');
        });
    }
}
