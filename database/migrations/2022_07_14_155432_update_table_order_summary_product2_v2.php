<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableOrderSummaryProduct2V2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('order_summary_product2', function (Blueprint $table) {
            $table->dateTime('expected_time')->nullable()->comment('dự kiến ngày về');
            $table->dateTime('delivery_expected_time')->nullable()->comment('dự kiến giao hàng');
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
            $table->dropColumn('expected_time');
            $table->dropColumn('delivery_expected_time');
        });
    }
}
