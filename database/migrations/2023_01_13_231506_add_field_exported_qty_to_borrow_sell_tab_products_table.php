<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldExportedQtyToBorrowSellTabProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('borrow_sell_tab_products', function (Blueprint $table) {
            $table->decimal('exported_qty', 10)->after('qty')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('borrow_sell_tab_products', function (Blueprint $table) {
            $table->dropColumn('exported_qty');
        });
    }
}
