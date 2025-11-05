<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterFieldInWarehouseImportLots extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('warehouse_import_lots', function (Blueprint $table) {
            $table->integer('type')->default(1);
            $table->unsignedBigInteger('parent_id')->nullable()->change();
            $table->unsignedBigInteger('beginning_stock_id')->nullable();
            $table->foreign('beginning_stock_id')->references('id')->on('beginning_stocks');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('warehouse_import_lots', function (Blueprint $table) {
            $table->dropColumn('type');
            $table->dropForeign(['beginning_stock_id']);
            $table->dropColumn('beginning_stock_id');
        });
    }
}
