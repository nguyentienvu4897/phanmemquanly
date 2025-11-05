<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterFieldInAccountingStockLogs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('accounting_stock_logs', function (Blueprint $table) {
            $table->unsignedBigInteger('beginning_stock_id')->nullable();
            $table->foreign('beginning_stock_id')->references('id')->on('beginning_stocks');
            $table->integer('type')->default(1);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('accounting_stock_logs', function (Blueprint $table) {
            $table->dropForeign(['beginning_stock_id']);
            $table->dropColumn('beginning_stock_id');
            $table->dropColumn('type');
        });
    }
}
