<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableOrderSummaryProduct2V9 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('order_summary_product2', function (Blueprint $table) {
            $table->float('arriving_qty', 12, 2)->default(0)->after('addition');
            $table->float('arrived_qty', 12, 2)->default(0)->after('arriving_qty');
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
            $table->dropColumn('arriving_qty');
            $table->dropColumn('arrived_qty');
        });
    }
}
