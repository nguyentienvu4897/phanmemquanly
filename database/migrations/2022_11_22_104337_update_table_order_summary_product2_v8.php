<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableOrderSummaryProduct2V8 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('order_summary_product2', function (Blueprint $table) {
            $table->dropColumn('contract_qty');
            $table->dropColumn('allocated_qty');
            $table->dropColumn('supplier_price');
            $table->dropColumn('guarantee');
            $table->dropColumn('listed_price');
            $table->dropColumn('expected_time');
            $table->dropColumn('delivery_expected_time');
            $table->dropColumn('expected_port');
            $table->dropColumn('root_supplier_price');
            $table->dropColumn('discount_price');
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
            //
        });
    }
}
