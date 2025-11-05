<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableInlandOrderSummaryNewProductsV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inland_order_summary_new_products', function (Blueprint $table) {
            $table->float('arriving_qty', 12, 2)->after('addition')->default(0);
            $table->float('arrived_qty', 12, 2)->after('arriving_qty')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inland_order_summary_new_products', function (Blueprint $table) {
            $table->dropColumn('arriving_qty');
            $table->dropColumn('arrived_qty');
        });
    }
}
