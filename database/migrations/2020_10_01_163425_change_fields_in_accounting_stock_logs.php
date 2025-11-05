<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeFieldsInAccountingStockLogs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('accounting_stock_logs', function (Blueprint $table) {
            $table->decimal('qty_before', 12, 2)->change();
            $table->decimal('change', 12, 2)->change();
            $table->decimal('qty_after', 12, 2)->change();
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
            $table->integer('qty_before')->change();
            $table->integer('change')->change();
            $table->integer('qty_after')->change();
        });
    }
}
