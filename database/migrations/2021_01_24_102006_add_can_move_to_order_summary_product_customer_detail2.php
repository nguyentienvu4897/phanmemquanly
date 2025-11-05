<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCanMoveToOrderSummaryProductCustomerDetail2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('order_summary_product_customer_detail2', function (Blueprint $table) {
            $table->boolean('can_be_move')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('order_summary_product_customer_detail2', function (Blueprint $table) {
            $table->dropColumn('can_be_move');
        });
    }
}
