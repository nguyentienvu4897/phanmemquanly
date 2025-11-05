<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddQtyToOrderSummaryProduct2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('order_summary_product2', function (Blueprint $table) {
            $table->decimal('contract_qty', 10, 2)->default(0);
            $table->decimal('allocated_qty', 10, 2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('order_summary_product2', function (Blueprint $table) {
            $table->dropColumn('contract_qty');
            $table->dropColumn('allocated_qty');
        });
    }
}
