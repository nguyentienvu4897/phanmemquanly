<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterStocks extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('stocks', function (Blueprint $table) {
            $table->renameColumn('total_quantity', 'total_qty');
            $table->renameColumn('prepick_quantity', 'prepick_qty');
            $table->integer('accounting_qty');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('stocks', function (Blueprint $table) {
            $table->renameColumn('total_qty', 'total_quantity');
            $table->renameColumn('prepick_qty', 'prepick_quantity');
            $table->dropColumn('accounting_qty');
        });
    }
}
